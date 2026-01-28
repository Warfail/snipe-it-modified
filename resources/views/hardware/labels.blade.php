<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Labels</title>

</head>
<body>

<?php
$settings->labels_width = $settings->labels_width - $settings->labels_display_sgutter;
$settings->labels_height = $settings->labels_height - $settings->labels_display_bgutter;
// No need to calculate QR size since we're removing it
?>

<style>
    body {
        font-family: arial, helvetica, sans-serif;
        width: {{ $settings->labels_pagewidth }}in;
        height: {{ $settings->labels_pageheight }}in;
        margin: {{ $settings->labels_pmargin_top }}in {{ $settings->left }}in {{ $settings->labels_pmargin_bottom }}in {{ $settings->labels_pmargin_left }}in;
        font-size: {{ $settings->labels_fontsize }}pt;
    }
    .label {
        width: {{ $settings->labels_width }}in;
        height: {{ $settings->labels_height }}in;
        padding: 0in;
        margin-right: {{ $settings->labels_display_sgutter }}in; /* the gutter */
        margin-bottom: {{ $settings->labels_display_bgutter }}in;
        display: inline-block;
        overflow: hidden;
    }
    .page-break  {
        page-break-after:always;
    }
    img.barcode {
        display:block;
        margin: 0 auto;
        width: 90%;
        max-height: 0.3in; /* Reduced to 0.3 inches */
        height: auto;
    }
    .tag-under-barcode {
        text-align: center;
        font-weight: bold;
        margin-top: 1px;
        margin-bottom: 2px;
        font-size: {{ $settings->labels_fontsize + 1 }}pt;
        clear: both;
        padding-top: 2px;
    }
    .label-header {
        width: 100%;
        display: flex;
        align-items: flex-start;
        margin-bottom: 1px; /* Minimal space */
    }
    .logo-container {
        flex: 0 0 auto;
        margin-right: 5px;
    }
    img.label-logo {
        height: 0.4in;
        width: auto;
        max-width: 0.6in;
    }
    .details-container {
        flex: 1;
        font-family: arial, helvetica, sans-serif;
        font-size: {{$settings->labels_fontsize}}pt;
        word-wrap: break-word;
        overflow: hidden;
        padding-top: 0;
    }
    .details-line {
        width: 100%;
        margin-bottom: 1px;
        line-height: 1.1;
    }
    .barcode-area {
        width: 100%;
        text-align: center;
        padding-top: 0;
        clear: both;
        margin-top: 0; /* No margin at all */
    }
    .next-padding {
        margin: {{ $settings->labels_pmargin_top }}in {{ $settings->labels_pmargin_right }}in {{ $settings->labels_pmargin_bottom }}in {{ $settings->labels_pmargin_left }}in;
    }
    @media print {
        .noprint {
            display: none !important;
        }
        .next-padding {
            margin: {{ $settings->labels_pmargin_top }}in {{ $settings->labels_pmargin_right }}in {{ $settings->labels_pmargin_bottom }}in {{ $settings->labels_pmargin_left }}in;
            font-size: 0;
        }
    }
    @media screen {
        .label {
            outline: .02in black solid; /* outline doesn't occupy space like border does */
        }
        .noprint {
            font-size: 13px;
            padding-bottom: 15px;
        }
    }
    @if ($snipeSettings->custom_css)
        {!! $snipeSettings->show_custom_css() !!}
    @endif
</style>

@foreach ($assets as $asset)
    <?php $count++; ?>
    <div class="label">

        <div class="label-header">
            @if ($settings->label_logo)
                <div class="logo-container">
                    <img class="label-logo" src="{{ Storage::disk('public')->url('').e($snipeSettings->label_logo) }}">
                </div>
            @endif
            
            <div class="details-container">
                @if ($settings->qr_text!='')
                    <div class="details-line">
                        <strong>{{ $settings->qr_text }}</strong>
                    </div>
                @endif
                @if (($settings->labels_display_company_name=='1') && ($asset->company))
                    <div class="details-line">
                        C: {{ $asset->company->name }}
                    </div>
                @endif
                @if (($settings->labels_display_name=='1') && ($asset->name!=''))
                    <div class="details-line">
                        N: {{ $asset->name }}
                    </div>
                @endif
                @if (($settings->labels_display_serial=='1') && ($asset->serial!=''))
                    <div class="details-line">
                        S: {{ $asset->serial }}
                    </div>
                @endif
                @if (($settings->labels_display_model=='1') && ($asset->model->name!=''))
                    <div class="details-line">
                        M: {{ $asset->model->name }} {{ $asset->model->model_number }}
                    </div>
                @endif
            </div>
        </div>

        <div class="barcode-area">
            <?php 
            // Check if barcode should show
            $show_barcode = false;
            if (isset($settings->alt_barcode_enabled) && $settings->alt_barcode_enabled == '1') {
                if (isset($settings->label2_1d_type) && $settings->label2_1d_type != '') {
                    $show_barcode = true;
                }
            }
            ?>
            
            @if ($show_barcode)
                <img src="{{ config('app.url') }}/hardware/{{ $asset->id }}/barcode" class="barcode">
                @if ($settings->labels_display_tag=='1')
                    <div class="tag-under-barcode">
                        {{ $asset->asset_tag }}
                    </div>
                @endif
            @else
                <!-- Fallback: Always show tag even if barcode is disabled -->
                @if ($settings->labels_display_tag=='1')
                    <div class="tag-under-barcode">
                        TAG: {{ $asset->asset_tag }}
                    </div>
                @endif
            @endif
        </div>

    </div>

    @if (($count % $settings->labels_per_page == 0) && $count!=count($assets))
    <div class="page-break"></div>
    <div class="next-padding">&nbsp;</div>
    @endif

@endforeach


</body>
</html>