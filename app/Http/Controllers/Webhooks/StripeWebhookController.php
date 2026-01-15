<?php

namespace App\Http\Controllers\Webhooks\Stripe;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use App\Models\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Log the received webhook data
            $this->logWebhookData($request->input());

            $requestData = $request->input();

            // Get the event type and data from the request
            $eventType = $requestData['type'];
            $eventData = $requestData;

            // Validate the incoming request
            if ($this->isInvalidRequest($eventType, $eventData)) {
                $this->logFileError('Invalid request payload', $eventType, $eventData);
                return false;
            }

            // Handle the event based on its type
            if ($this->handleEvent($eventType, $eventData)) {
                $this->logToFile('stripe_webhook_log.txt', 'Webhook processed and data saved successfully', []);
                return true;
            }

            // Log file save error
            $this->logFileError('Failed to save data to file', $eventType, $eventData);
            return false;
        } catch (\Exception $e) {
            $this->logFileError('Internal Server Error: ' . $e->getMessage(), 'exception', $e);
            return false;
        }
    }

    private function logWebhookData(array $data): void
    {
        $provider = 'stripe';

        // Save data to the database
        $this->logToDatabase($provider, 'Webhook received', $data['type'] ?? 'unknown', $data);

        // Save data to a file (optional)
        $this->logToFile('stripe_webhook_log.txt', 'Webhook received:', $data);
    }

    private function logToDatabase(string $provider, string $message, string $eventType, $eventData): void
    {
        Webhook::create([
            'provider' => $provider,
            'name' => $eventType,
            'metadata' => [
                'message' => $message,
                'data' => $eventData,
                'timestamp' => now(),
            ],
        ]);
    }

    private function isInvalidRequest($eventType, $eventData): bool
    {
        return is_null($eventType) || is_null($eventData);
    }

    private function handleEvent($eventType, $eventData): bool
    {
        $eventHandlers = [
            'account.updated' => 'handleAccountUpdated',
            'account.application.authorized' => 'handleAccountApplicationAuthorized',
            'account.application.deauthorized' => 'handleAccountApplicationDeauthorized',
            'account.external_account.created' => 'handleAccountExternalAccountCreated',
            'account.external_account.deleted' => 'handleAccountExternalAccountDeleted',
            'account.external_account.updated' => 'handleAccountExternalAccountUpdated',
            'application_fee.created' => 'handleApplicationFeeCreated',
            'application_fee.refunded' => 'handleApplicationFeeRefunded',
            'application_fee.refund.updated' => 'handleApplicationFeeRefundUpdated',
            'balance.available' => 'handleBalanceAvailable',
            'billing_portal.configuration.created' => 'handleBillingPortalConfigurationCreated',
            'billing_portal.configuration.updated' => 'handleBillingPortalConfigurationUpdated',
            'capability.updated' => 'handleCapabilityUpdated',
            'cash_balance.funds_available' => 'handleCashBalanceFundsAvailable',
            'charge.captured' => 'handleChargeCaptured',
            'charge.expired' => 'handleChargeExpired',
            'charge.failed' => 'handleChargeFailed',
            'charge.pending' => 'handleChargePending',
            'charge.refunded' => 'handleChargeRefunded',
            'charge.succeeded' => 'handleChargeSucceeded',
            'charge.updated' => 'handleChargeUpdated',
            'checkout.session.async_payment_failed' => 'handleCheckoutSessionAsyncPaymentFailed',
            'checkout.session.async_payment_succeeded' => 'handleCheckoutSessionAsyncPaymentSucceeded',
            'checkout.session.completed' => 'handleCheckoutSessionCompleted',
            'coupon.created' => 'handleCouponCreated',
            'coupon.deleted' => 'handleCouponDeleted',
            'coupon.updated' => 'handleCouponUpdated',
            'credit_note.created' => 'handleCreditNoteCreated',
            'credit_note.updated' => 'handleCreditNoteUpdated',
            'credit_note.voided' => 'handleCreditNoteVoided',
            'customer.created' => 'handleCustomerCreated',
            'customer.deleted' => 'handleCustomerDeleted',
            'customer.updated' => 'handleCustomerUpdated',
            'customer.discount.created' => 'handleCustomerDiscountCreated',
            'customer.discount.deleted' => 'handleCustomerDiscountDeleted',
            'customer.discount.updated' => 'handleCustomerDiscountUpdated',
            'customer.source.created' => 'handleCustomerSourceCreated',
            'customer.source.deleted' => 'handleCustomerSourceDeleted',
            'customer.source.expiring' => 'handleCustomerSourceExpiring',
            'customer.source.updated' => 'handleCustomerSourceUpdated',
            'customer.subscription.created' => 'handleCustomerSubscriptionCreated',
            'customer.subscription.deleted' => 'handleCustomerSubscriptionDeleted',
            'customer.subscription.paused' => 'handleCustomerSubscriptionPaused',
            'customer.subscription.pending_update_applied' => 'handleCustomerSubscriptionPendingUpdateApplied',
            'customer.subscription.pending_update_expired' => 'handleCustomerSubscriptionPendingUpdateExpired',
            'customer.subscription.resumed' => 'handleCustomerSubscriptionResumed',
            'customer.subscription.trial_will_end' => 'handleCustomerSubscriptionTrialWillEnd',
            'customer.subscription.updated' => 'handleCustomerSubscriptionUpdated',
            'customer.tax_id.created' => 'handleCustomerTaxIdCreated',
            'customer.tax_id.deleted' => 'handleCustomerTaxIdDeleted',
            'customer.tax_id.updated' => 'handleCustomerTaxIdUpdated',
            'discount.created' => 'handleDiscountCreated',
            'discount.deleted' => 'handleDiscountDeleted',
            'discount.updated' => 'handleDiscountUpdated',
            'dispute.closed' => 'handleDisputeClosed',
            'dispute.created' => 'handleDisputeCreated',
            'dispute.funds_reinstated' => 'handleDisputeFundsReinstated',
            'dispute.funds_withdrawn' => 'handleDisputeFundsWithdrawn',
            'dispute.updated' => 'handleDisputeUpdated',
            'financial_connections.account.created' => 'handleFinancialConnectionsAccountCreated',
            'financial_connections.account.deactivated' => 'handleFinancialConnectionsAccountDeactivated',
            'financial_connections.account.disconnected' => 'handleFinancialConnectionsAccountDisconnected',
            'financial_connections.account.reactivated' => 'handleFinancialConnectionsAccountReactivated',
            'financial_connections.account.refreshed_balance' => 'handleFinancialConnectionsAccountRefreshedBalance',
            'identity.verification_session.canceled' => 'handleIdentityVerificationSessionCanceled',
            'identity.verification_session.created' => 'handleIdentityVerificationSessionCreated',
            'identity.verification_session.processing' => 'handleIdentityVerificationSessionProcessing',
            'identity.verification_session.requires_input' => 'handleIdentityVerificationSessionRequiresInput',
            'identity.verification_session.verified' => 'handleIdentityVerificationSessionVerified',
            'invoice.created' => 'handleInvoiceCreated',
            'invoice.deleted' => 'handleInvoiceDeleted',
            'invoice.finalization_failed' => 'handleInvoiceFinalizationFailed',
            'invoice.finalized' => 'handleInvoiceFinalized',
            'invoice.marked_uncollectible' => 'handleInvoiceMarkedUncollectible',
            'invoice.paid' => 'handleInvoicePaid',
            'invoice.payment_action_required' => 'handleInvoicePaymentActionRequired',
            'invoice.payment_failed' => 'handleInvoicePaymentFailed',
            'invoice.payment_succeeded' => 'handleInvoicePaymentSucceeded',
            'invoice.sent' => 'handleInvoiceSent',
            'invoice.upcoming' => 'handleInvoiceUpcoming',
            'invoice.updated' => 'handleInvoiceUpdated',
            'invoice.voided' => 'handleInvoiceVoided',
            'invoiceitem.created' => 'handleInvoiceItemCreated',
            'invoiceitem.deleted' => 'handleInvoiceItemDeleted',
            'invoiceitem.updated' => 'handleInvoiceItemUpdated',
            'issuing_authorization.created' => 'handleIssuingAuthorizationCreated',
            'issuing_authorization.request' => 'handleIssuingAuthorizationRequest',
            'issuing_authorization.updated' => 'handleIssuingAuthorizationUpdated',
            'issuing_card.created' => 'handleIssuingCardCreated',
            'issuing_card.updated' => 'handleIssuingCardUpdated',
            'issuing_cardholder.created' => 'handleIssuingCardholderCreated',
            'issuing_cardholder.updated' => 'handleIssuingCardholderUpdated',
            'issuing_dispute.closed' => 'handleIssuingDisputeClosed',
            'issuing_dispute.created' => 'handleIssuingDisputeCreated',
            'issuing_dispute.funds_reinstated' => 'handleIssuingDisputeFundsReinstated',
            'issuing_dispute.submitted' => 'handleIssuingDisputeSubmitted',
            'issuing_dispute.updated' => 'handleIssuingDisputeUpdated',
            'issuing_transaction.created' => 'handleIssuingTransactionCreated',
            'issuing_transaction.updated' => 'handleIssuingTransactionUpdated',
            'mandate.updated' => 'handleMandateUpdated',
            'order.created' => 'handleOrderCreated',
            'order.payment_failed' => 'handleOrderPaymentFailed',
            'order.payment_succeeded' => 'handleOrderPaymentSucceeded',
            'order.updated' => 'handleOrderUpdated',
            'payment_intent.amount_capturable_updated' => 'handlePaymentIntentAmountCapturableUpdated',
            'payment_intent.canceled' => 'handlePaymentIntentCanceled',
            'payment_intent.created' => 'handlePaymentIntentCreated',
            'payment_intent.partially_funded' => 'handlePaymentIntentPartiallyFunded',
            'payment_intent.payment_failed' => 'handlePaymentIntentPaymentFailed',
            'payment_intent.processing' => 'handlePaymentIntentProcessing',
            'payment_intent.requires_action' => 'handlePaymentIntentRequiresAction',
            'payment_intent.succeeded' => 'handlePaymentIntentSucceeded',
            'payment_method.attached' => 'handlePaymentMethodAttached',
            'payment_method.automatically_updated' => 'handlePaymentMethodAutomaticallyUpdated',
            'payment_method.detached' => 'handlePaymentMethodDetached',
            'payment_method.updated' => 'handlePaymentMethodUpdated',
            'payout.canceled' => 'handlePayoutCanceled',
            'payout.created' => 'handlePayoutCreated',
            'payout.failed' => 'handlePayoutFailed',
            'payout.paid' => 'handlePayoutPaid',
            'payout.updated' => 'handlePayoutUpdated',
            'person.created' => 'handlePersonCreated',
            'person.deleted' => 'handlePersonDeleted',
            'person.updated' => 'handlePersonUpdated',
            'plan.created' => 'handlePlanCreated',
            'plan.deleted' => 'handlePlanDeleted',
            'plan.updated' => 'handlePlanUpdated',
            'price.created' => 'handlePriceCreated',
            'price.deleted' => 'handlePriceDeleted',
            'price.updated' => 'handlePriceUpdated',
            'product.created' => 'handleProductCreated',
            'product.deleted' => 'handleProductDeleted',
            'product.updated' => 'handleProductUpdated',
            'promotion_code.created' => 'handlePromotionCodeCreated',
            'promotion_code.updated' => 'handlePromotionCodeUpdated',
            'quote.accepted' => 'handleQuoteAccepted',
            'quote.canceled' => 'handleQuoteCanceled',
            'quote.created' => 'handleQuoteCreated',
            'quote.finalized' => 'handleQuoteFinalized',
            'radar.early_fraud_warning.created' => 'handleRadarEarlyFraudWarningCreated',
            'radar.early_fraud_warning.updated' => 'handleRadarEarlyFraudWarningUpdated',
            'recipient.created' => 'handleRecipientCreated',
            'recipient.deleted' => 'handleRecipientDeleted',
            'recipient.updated' => 'handleRecipientUpdated',
            'refund.created' => 'handleRefundCreated',
            'refund.updated' => 'handleRefundUpdated',
            'reporting.report_run.failed' => 'handleReportingReportRunFailed',
            'reporting.report_run.succeeded' => 'handleReportingReportRunSucceeded',
            'reporting.report_type.updated' => 'handleReportingReportTypeUpdated',
            'review.closed' => 'handleReviewClosed',
            'review.opened' => 'handleReviewOpened',
            'setup_intent.canceled' => 'handleSetupIntentCanceled',
            'setup_intent.created' => 'handleSetupIntentCreated',
            'setup_intent.requires_action' => 'handleSetupIntentRequiresAction',
            'setup_intent.setup_failed' => 'handleSetupIntentSetupFailed',
            'setup_intent.succeeded' => 'handleSetupIntentSucceeded',
            'sigma.scheduled_query_run.created' => 'handleSigmaScheduledQueryRunCreated',
            'sku.created' => 'handleSkuCreated',
            'sku.deleted' => 'handleSkuDeleted',
            'sku.updated' => 'handleSkuUpdated',
            'source.canceled' => 'handleSourceCanceled',
            'source.chargeable' => 'handleSourceChargeable',
            'source.failed' => 'handleSourceFailed',
            'source.mandate_notification' => 'handleSourceMandateNotification',
            'source.refund_attributes_required' => 'handleSourceRefundAttributesRequired',
            'source.transaction.created' => 'handleSourceTransactionCreated',
            'source.transaction.updated' => 'handleSourceTransactionUpdated',
            'subscription_schedule.aborted' => 'handleSubscriptionScheduleAborted',
            'subscription_schedule.canceled' => 'handleSubscriptionScheduleCanceled',
            'subscription_schedule.completed' => 'handleSubscriptionScheduleCompleted',
            'subscription_schedule.created' => 'handleSubscriptionScheduleCreated',
            'subscription_schedule.expiring' => 'handleSubscriptionScheduleExpiring',
            'subscription_schedule.released' => 'handleSubscriptionScheduleReleased',
            'subscription_schedule.updated' => 'handleSubscriptionScheduleUpdated',
            'tax_rate.created' => 'handleTaxRateCreated',
            'tax_rate.updated' => 'handleTaxRateUpdated',
            'terminal.reader.action_failed' => 'handleTerminalReaderActionFailed',
            'terminal.reader.action_succeeded' => 'handleTerminalReaderActionSucceeded',
            'test_helpers.test_clock.advancing' => 'handleTestHelpersTestClockAdvancing',
            'test_helpers.test_clock.created' => 'handleTestHelpersTestClockCreated',
            'test_helpers.test_clock.deleted' => 'handleTestHelpersTestClockDeleted',
            'test_helpers.test_clock.internal_failure' => 'handleTestHelpersTestClockInternalFailure',
            'test_helpers.test_clock.ready' => 'handleTestHelpersTestClockReady',
            'topup.canceled' => 'handleTopupCanceled',
            'topup.created' => 'handleTopupCreated',
            'topup.failed' => 'handleTopupFailed',
            'topup.reversed' => 'handleTopupReversed',
            'topup.succeeded' => 'handleTopupSucceeded',
            'transfer.created' => 'handleTransferCreated',
            'transfer.reversed' => 'handleTransferReversed',
            'transfer.updated' => 'handleTransferUpdated',
            'treasury.credit_reversal.created' => 'handleTreasuryCreditReversalCreated',
            'treasury.credit_reversal.posted' => 'handleTreasuryCreditReversalPosted',
            'treasury.debit_reversal.completed' => 'handleTreasuryDebitReversalCompleted',
            'treasury.debit_reversal.created' => 'handleTreasuryDebitReversalCreated',
            'treasury.debit_reversal.initializing' => 'handleTreasuryDebitReversalInitializing',
            'treasury.inbound_transfer.canceled' => 'handleTreasuryInboundTransferCanceled',
            'treasury.inbound_transfer.created' => 'handleTreasuryInboundTransferCreated',
            'treasury.inbound_transfer.failed' => 'handleTreasuryInboundTransferFailed',
            'treasury.inbound_transfer.succeeded' => 'handleTreasuryInboundTransferSucceeded',
            'treasury.outbound_payment.canceled' => 'handleTreasuryOutboundPaymentCanceled',
            'treasury.outbound_payment.created' => 'handleTreasuryOutboundPaymentCreated',
            'treasury.outbound_payment.expected_arrival_date_updated' => 'handleTreasuryOutboundPaymentExpectedArrivalDateUpdated',
            'treasury.outbound_payment.failed' => 'handleTreasuryOutboundPaymentFailed',
            'treasury.outbound_payment.posted' => 'handleTreasuryOutboundPaymentPosted',
            'treasury.outbound_payment.returned' => 'handleTreasuryOutboundPaymentReturned',
            'treasury.outbound_transfer.canceled' => 'handleTreasuryOutboundTransferCanceled',
            'treasury.outbound_transfer.created' => 'handleTreasuryOutboundTransferCreated',
            'treasury.outbound_transfer.expected_arrival_date_updated' => 'handleTreasuryOutboundTransferExpectedArrivalDateUpdated',
            'treasury.outbound_transfer.failed' => 'handleTreasuryOutboundTransferFailed',
            'treasury.outbound_transfer.posted' => 'handleTreasuryOutboundTransferPosted',
            'treasury.outbound_transfer.returned' => 'handleTreasuryOutboundTransferReturned',
            'treasury.received_credit.created' => 'handleTreasuryReceivedCreditCreated',
            'treasury.received_credit.failed' => 'handleTreasuryReceivedCreditFailed',
            'treasury.received_credit.succeeded' => 'handleTreasuryReceivedCreditSucceeded',
            'treasury.received_debit.created' => 'handleTreasuryReceivedDebitCreated',
            'checkout.session.expired' => 'handleCheckoutSessionExpired',
        ];


        if (isset($eventHandlers[$eventType])) {
            $handler = $eventHandlers[$eventType];
            if(method_exists($this, $handler)){
                return $this->$handler($eventData);
            } else {
                return $this->saveDataToFile($eventType, $eventData);
            }
        }

        // Log unrecognized event type
        $this->logToFile('stripe_webhook_log.txt', 'Unrecognized event type', ['event_type' => $eventType]);
        return false;
    }

    private function handleInvoicePaymentSucceeded($eventData): bool
    {
        return $this->saveDataToFile('invoice_payment_succeeded', $eventData);
    }

    private function handlePaymentIntentSucceeded($eventData): bool
    {
        return $this->saveDataToFile('payment_intent_succeeded', $eventData);
    }

    private function handleChargeRefunded($eventData): bool
    {
        return $this->saveDataToFile('charge_refunded', $eventData);
    }

    private function saveDataToFile($eventType, $eventData): bool
    {
        $fileNames = [
            'invoice_payment_succeeded' => 'invoice_log.txt',
            'payment_intent_succeeded' => 'payment_intent_log.txt',
            'charge_refunded' => 'charge_log.txt',
        ];

        if (isset($fileNames[$eventType])) {
            $fileName = $fileNames[$eventType];
            $filePath = storage_path('logs/stripe/' . $fileName);

            if (!File::exists($filePath)) {
                File::makeDirectory(dirname($filePath), 0755, true, true);
                File::put($filePath, '');
            }

            $logData = "\nEvent: " . ucfirst(str_replace('_', ' ', $eventType)) . " at " . date('M d, Y H:i:s') . "\n" . print_r($eventData, true);

            return File::append($filePath, $logData);
        }

        return false;
    }

    private function logToFile(string $fileName, string $message, array $data = []): void
    {
        $filePath = storage_path('logs/stripe/' . $fileName);

        if (!File::exists($filePath)) {
            File::makeDirectory(dirname($filePath), 0755, true, true);
            File::put($filePath, '');
        }

        $logData = "\n" . $message . ' at ' . date('M d, Y H:i:s') . "\n" . print_r($data, true);
        File::append($filePath, $logData);
    }

    private function logFileError(string $message, string $eventType, $eventData): void
    {
        $errorData = ['event_type' => $eventType, 'event_data' => $eventData];
        $this->logToFile('stripe_webhook_error_log.txt', $message, $errorData);
    }
}
