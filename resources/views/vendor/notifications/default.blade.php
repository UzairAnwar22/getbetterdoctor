<table
    style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; width: 100%; margin: 0;border-radius:25px">
    <thead>
        <tr style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
            <td width="600"
                style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;"
                valign="top">
                <div
                    style="font-family: 'Roboto', sans-serif !important; margin:0 16px 0 16px;font-size:16px;font-weight:400;color:#000;padding: 10px 0;line-height: 22px">
                    @yield('header', view('vendor.notifications.common.header'))
                </div>
            </td>
        </tr>
    </thead>
    <tbody>
        <tr style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
            <td width="600"
                style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;"
                valign="top">
                <table
                    style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; width: 100%; background-color: #fff; margin: 0;border-radius:25px">
                    <tbody>
                        <tr
                            style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                            <td width="600"
                                style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;padding: 25px;"
                                valign="top">
                                <div
                                    style="font-family: 'Roboto', sans-serif !important; margin:0 16px 0 16px;font-size:16px;font-weight:400;color:#000;padding: 10px 0;line-height: 24px">
                                    @yield('main-header', view('vendor.notifications.common.main-header'))
                                </div>
                                <div
                                    style="font-family: 'Roboto', sans-serif !important; margin:0 16px 0 16px;font-size:16px;font-weight:400;color:#000;padding: 10px 0;line-height: 24px">
                                    @yield('body')
                                </div>
                                <div
                                    style="font-family: 'Roboto', sans-serif !important; margin:0 12px 0 12px;font-size:14px;font-weight:200;color:#000;padding: 10px 0;line-height: 24px">
                                    @yield('support', view('vendor.notifications.common.support'))
                                </div>
                                {{--<div
                                    style="font-family: 'Roboto', sans-serif !important; margin:0 16px 0 16px;font-size:16px;font-weight:400;color:#000;padding: 10px 0;line-height: 24px">
                                    @yield('signature', view('vendor.notifications.common.signature'))
                                </div>--}}
                                {{-- <div
                                    style="font-family: 'Roboto', sans-serif !important; margin:0 16px 0 16px;font-size:16px;font-weight:400;color:#000;padding: 10px 0;line-height: 24px">
                                    @yield('branding', view('vendor.notifications.common.branding'))
                                </div> --}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
    {{--<tfoot>
        <tr style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
            <td width="600"
                style="font-family: 'Roboto', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;"
                valign="top">
                <div
                    style="font-family: 'Roboto', sans-serif !important; margin:0 16px 0 16px;font-size:16px;font-weight:400;color:#000;padding: 10px 0;line-height: 22px">
                    @yield('footer', view('vendor.notifications.common.footer'))
                </div>
            </td>
        </tr>
    </tfoot>--}}
</table>
