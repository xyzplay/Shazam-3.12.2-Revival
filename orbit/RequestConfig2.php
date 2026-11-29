<?php
header("Content-Type: application/xml; charset=UTF-8");
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");

$scheme = (
    !empty($_SERVER["HTTPS"]) &&
    $_SERVER["HTTPS"] !== "off"
) ? "https" : "http";

$host = $_SERVER["HTTP_HOST"];

$endpoint = $scheme . "://" . $host . "/";

$xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<RequestConfigResponse>
    <requestConfig2>
        <elements>
            <elements>
                <key>c_endpoint</key>
                <value>{$endpoint}</value>
            </elements>
            <elements>
                <key>d_appId</key>
                <value>shazam</value>
            </elements>
            <elements>
                <key>service</key>
                <value>cn=V11,cn=Config,cn=SmartClub,cn=ShazamId,cn=services</value>
            </elements>
            <elements>
                <key>microinitialmilliseconds</key>
                <value>1000</value>
            </elements>
            <elements>
                <key>microintervalmilliseconds</key>
                <value>5000</value>
            </elements>
            <elements>
                <key>samplerate</key>
                <value>44100</value>
            </elements>
            <elements>
                <key>sampleseconds</key>
                <value>5</value>
            </elements>
        </elements>
        <dialogues/>
        <raslices/>
        <status>
            <caption>OK</caption>
            <description>Service available</description>
        </status>
        <upgrade>
            <intentUri/>
        </upgrade>
        <availableupdate>
            <intentUri/>
            <notifyEnabled>false</notifyEnabled>
            <statusBarText/>
            <statusItemTitleText/>
            <statusItemBodyText/>
        </availableupdate>
    </requestConfig2>
</RequestConfigResponse>
XML;

echo $xml;
exit;
?>
