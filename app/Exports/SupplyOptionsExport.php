<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\SupplyOptions;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class SupplyOptionsExport implements FromCollection, WithHeadings {
	/**
	* @return \Illuminate\Support\Collection
	*/
	public function collection(): Collection {
		$supplyOptions = SupplyOptions::with('usageFrequency.dose.medication')
			->orderBy('id', 'desc')
			->get();

		return $supplyOptions->map(function ($supplyOption) {
			return [
				'id' => $supplyOption->id,
				'medication' => $supplyOption->usageFrequency->dose->medication->name,
				'dose' => $supplyOption->usageFrequency->dose->dose_title,
				'usage_frequency' => $supplyOption->usageFrequency->frequency_times . ' ' . $supplyOption->usageFrequency->frequency,
				'no_of_months' => $supplyOption->no_of_months,
				'shipping_frequency' => $supplyOption->shipping_frequency,
				'mdi_id' => $supplyOption->mdi_id,
				'is_doctor_visit_waived?' => $supplyOption->doctor_visit_waived ? 'Yes' : 'No',
				'doctor_visit_charges' => $supplyOption->doctor_visit_charges,
				'is_popular' => $supplyOption->is_most_popular ? 'Yes' : 'No',
				'is_default' => $supplyOption->is_default ? 'Yes' : 'No',
				'is_active' => $supplyOption->status ? 'Yes' : 'No',
				'created_at' => $supplyOption->created_at,
				'updated_at' => $supplyOption->updated_at 
			];
		});
	}

	public function headings(): array {
		return [
			'ID', 
			'Medication', 
			'Dose', 
			'Usage Frequency', 
			'No Of Months',
			'Shipping Frequency',
			'MDI ID',
			'Is Doctor Visit Waived?',
			'Doctor Visit Charges',
			'Is Popular?',
			'Is Default?',
			'Is Active?',
			'Created At',
			'Updated At'
		];
	}
}