<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesComparisonValue extends \Google\Model
{
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_UNSPECIFIED = 'CONTENT_DURATION_UNSPECIFIED';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_UNKNOWN = 'CONTENT_DURATION_UNKNOWN';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_0_TO_1_MIN = 'CONTENT_DURATION_0_TO_1_MIN';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_1_TO_5_MIN = 'CONTENT_DURATION_1_TO_5_MIN';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_5_TO_15_MIN = 'CONTENT_DURATION_5_TO_15_MIN';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_15_TO_30_MIN = 'CONTENT_DURATION_15_TO_30_MIN';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_30_TO_60_MIN = 'CONTENT_DURATION_30_TO_60_MIN';
  
  public const CONTENT_DURATION_VALUE_CONTENT_DURATION_OVER_60_MIN = 'CONTENT_DURATION_OVER_60_MIN';
  
  public const CONTENT_STREAM_TYPE_VALUE_CONTENT_STREAM_TYPE_UNSPECIFIED = 'CONTENT_STREAM_TYPE_UNSPECIFIED';
  
  public const CONTENT_STREAM_TYPE_VALUE_CONTENT_LIVE_STREAM = 'CONTENT_LIVE_STREAM';
  
  public const CONTENT_STREAM_TYPE_VALUE_CONTENT_ON_DEMAND = 'CONTENT_ON_DEMAND';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_UNSPECIFIED = 'RULE_DEVICE_TYPE_UNSPECIFIED';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_COMPUTER = 'RULE_DEVICE_TYPE_COMPUTER';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_CONNECTED_TV = 'RULE_DEVICE_TYPE_CONNECTED_TV';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_SMART_PHONE = 'RULE_DEVICE_TYPE_SMART_PHONE';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_TABLET = 'RULE_DEVICE_TYPE_TABLET';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_CONNECTED_DEVICE = 'RULE_DEVICE_TYPE_CONNECTED_DEVICE';
  
  public const DEVICE_TYPE_VALUE_RULE_DEVICE_TYPE_SET_TOP_BOX = 'RULE_DEVICE_TYPE_SET_TOP_BOX';
  
  public const ENVIRONMENT_VALUE_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_VALUE_ENVIRONMENT_WEB_OPTIMIZED = 'ENVIRONMENT_WEB_OPTIMIZED';
  
  public const ENVIRONMENT_VALUE_ENVIRONMENT_WEB_NOT_OPTIMIZED = 'ENVIRONMENT_WEB_NOT_OPTIMIZED';
  
  public const ENVIRONMENT_VALUE_ENVIRONMENT_APP = 'ENVIRONMENT_APP';
  
  public const EXCHANGE_VALUE_EXCHANGE_UNSPECIFIED = 'EXCHANGE_UNSPECIFIED';
  
  public const EXCHANGE_VALUE_EXCHANGE_GOOGLE_AD_MANAGER = 'EXCHANGE_GOOGLE_AD_MANAGER';
  
  public const EXCHANGE_VALUE_EXCHANGE_APPNEXUS = 'EXCHANGE_APPNEXUS';
  
  public const EXCHANGE_VALUE_EXCHANGE_BRIGHTROLL = 'EXCHANGE_BRIGHTROLL';
  
  public const EXCHANGE_VALUE_EXCHANGE_ADFORM = 'EXCHANGE_ADFORM';
  
  public const EXCHANGE_VALUE_EXCHANGE_ADMETA = 'EXCHANGE_ADMETA';
  
  public const EXCHANGE_VALUE_EXCHANGE_ADMIXER = 'EXCHANGE_ADMIXER';
  
  public const EXCHANGE_VALUE_EXCHANGE_ADSMOGO = 'EXCHANGE_ADSMOGO';
  
  public const EXCHANGE_VALUE_EXCHANGE_ADSWIZZ = 'EXCHANGE_ADSWIZZ';
  
  public const EXCHANGE_VALUE_EXCHANGE_BIDSWITCH = 'EXCHANGE_BIDSWITCH';
  
  public const EXCHANGE_VALUE_EXCHANGE_BRIGHTROLL_DISPLAY = 'EXCHANGE_BRIGHTROLL_DISPLAY';
  
  public const EXCHANGE_VALUE_EXCHANGE_CADREON = 'EXCHANGE_CADREON';
  
  public const EXCHANGE_VALUE_EXCHANGE_DAILYMOTION = 'EXCHANGE_DAILYMOTION';
  
  public const EXCHANGE_VALUE_EXCHANGE_FIVE = 'EXCHANGE_FIVE';
  
  public const EXCHANGE_VALUE_EXCHANGE_FLUCT = 'EXCHANGE_FLUCT';
  
  public const EXCHANGE_VALUE_EXCHANGE_FREEWHEEL = 'EXCHANGE_FREEWHEEL';
  
  public const EXCHANGE_VALUE_EXCHANGE_GENIEE = 'EXCHANGE_GENIEE';
  
  public const EXCHANGE_VALUE_EXCHANGE_GUMGUM = 'EXCHANGE_GUMGUM';
  
  public const EXCHANGE_VALUE_EXCHANGE_IMOBILE = 'EXCHANGE_IMOBILE';
  
  public const EXCHANGE_VALUE_EXCHANGE_IBILLBOARD = 'EXCHANGE_IBILLBOARD';
  
  public const EXCHANGE_VALUE_EXCHANGE_IMPROVE_DIGITAL = 'EXCHANGE_IMPROVE_DIGITAL';
  
  public const EXCHANGE_VALUE_EXCHANGE_INDEX = 'EXCHANGE_INDEX';
  
  public const EXCHANGE_VALUE_EXCHANGE_KARGO = 'EXCHANGE_KARGO';
  
  public const EXCHANGE_VALUE_EXCHANGE_MICROAD = 'EXCHANGE_MICROAD';
  
  public const EXCHANGE_VALUE_EXCHANGE_MOPUB = 'EXCHANGE_MOPUB';
  
  public const EXCHANGE_VALUE_EXCHANGE_NEND = 'EXCHANGE_NEND';
  
  public const EXCHANGE_VALUE_EXCHANGE_ONE_BY_AOL_DISPLAY = 'EXCHANGE_ONE_BY_AOL_DISPLAY';
  
  public const EXCHANGE_VALUE_EXCHANGE_ONE_BY_AOL_MOBILE = 'EXCHANGE_ONE_BY_AOL_MOBILE';
  
  public const EXCHANGE_VALUE_EXCHANGE_ONE_BY_AOL_VIDEO = 'EXCHANGE_ONE_BY_AOL_VIDEO';
  
  public const EXCHANGE_VALUE_EXCHANGE_OOYALA = 'EXCHANGE_OOYALA';
  
  public const EXCHANGE_VALUE_EXCHANGE_OPENX = 'EXCHANGE_OPENX';
  
  public const EXCHANGE_VALUE_EXCHANGE_PERMODO = 'EXCHANGE_PERMODO';
  
  public const EXCHANGE_VALUE_EXCHANGE_PLATFORMONE = 'EXCHANGE_PLATFORMONE';
  
  public const EXCHANGE_VALUE_EXCHANGE_PLATFORMID = 'EXCHANGE_PLATFORMID';
  
  public const EXCHANGE_VALUE_EXCHANGE_PUBMATIC = 'EXCHANGE_PUBMATIC';
  
  public const EXCHANGE_VALUE_EXCHANGE_PULSEPOINT = 'EXCHANGE_PULSEPOINT';
  
  public const EXCHANGE_VALUE_EXCHANGE_REVENUEMAX = 'EXCHANGE_REVENUEMAX';
  
  public const EXCHANGE_VALUE_EXCHANGE_RUBICON = 'EXCHANGE_RUBICON';
  
  public const EXCHANGE_VALUE_EXCHANGE_SMARTCLIP = 'EXCHANGE_SMARTCLIP';
  
  public const EXCHANGE_VALUE_EXCHANGE_SMARTRTB = 'EXCHANGE_SMARTRTB';
  
  public const EXCHANGE_VALUE_EXCHANGE_SMARTSTREAMTV = 'EXCHANGE_SMARTSTREAMTV';
  
  public const EXCHANGE_VALUE_EXCHANGE_SOVRN = 'EXCHANGE_SOVRN';
  
  public const EXCHANGE_VALUE_EXCHANGE_SPOTXCHANGE = 'EXCHANGE_SPOTXCHANGE';
  
  public const EXCHANGE_VALUE_EXCHANGE_STROER = 'EXCHANGE_STROER';
  
  public const EXCHANGE_VALUE_EXCHANGE_TEADSTV = 'EXCHANGE_TEADSTV';
  
  public const EXCHANGE_VALUE_EXCHANGE_TELARIA = 'EXCHANGE_TELARIA';
  
  public const EXCHANGE_VALUE_EXCHANGE_TVN = 'EXCHANGE_TVN';
  
  public const EXCHANGE_VALUE_EXCHANGE_UNITED = 'EXCHANGE_UNITED';
  
  public const EXCHANGE_VALUE_EXCHANGE_YIELDLAB = 'EXCHANGE_YIELDLAB';
  
  public const EXCHANGE_VALUE_EXCHANGE_YIELDMO = 'EXCHANGE_YIELDMO';
  
  public const EXCHANGE_VALUE_EXCHANGE_UNRULYX = 'EXCHANGE_UNRULYX';
  
  public const EXCHANGE_VALUE_EXCHANGE_OPEN8 = 'EXCHANGE_OPEN8';
  
  public const EXCHANGE_VALUE_EXCHANGE_TRITON = 'EXCHANGE_TRITON';
  
  public const EXCHANGE_VALUE_EXCHANGE_TRIPLELIFT = 'EXCHANGE_TRIPLELIFT';
  
  public const EXCHANGE_VALUE_EXCHANGE_TABOOLA = 'EXCHANGE_TABOOLA';
  
  public const EXCHANGE_VALUE_EXCHANGE_INMOBI = 'EXCHANGE_INMOBI';
  
  public const EXCHANGE_VALUE_EXCHANGE_SMAATO = 'EXCHANGE_SMAATO';
  
  public const EXCHANGE_VALUE_EXCHANGE_AJA = 'EXCHANGE_AJA';
  
  public const EXCHANGE_VALUE_EXCHANGE_SUPERSHIP = 'EXCHANGE_SUPERSHIP';
  
  public const EXCHANGE_VALUE_EXCHANGE_NEXSTAR_DIGITAL = 'EXCHANGE_NEXSTAR_DIGITAL';
  
  public const EXCHANGE_VALUE_EXCHANGE_WAZE = 'EXCHANGE_WAZE';
  
  public const EXCHANGE_VALUE_EXCHANGE_SOUNDCAST = 'EXCHANGE_SOUNDCAST';
  
  public const EXCHANGE_VALUE_EXCHANGE_SHARETHROUGH = 'EXCHANGE_SHARETHROUGH';
  
  public const EXCHANGE_VALUE_EXCHANGE_FYBER = 'EXCHANGE_FYBER';
  
  public const EXCHANGE_VALUE_EXCHANGE_RED_FOR_PUBLISHERS = 'EXCHANGE_RED_FOR_PUBLISHERS';
  
  public const EXCHANGE_VALUE_EXCHANGE_MEDIANET = 'EXCHANGE_MEDIANET';
  
  public const EXCHANGE_VALUE_EXCHANGE_TAPJOY = 'EXCHANGE_TAPJOY';
  
  public const EXCHANGE_VALUE_EXCHANGE_VISTAR = 'EXCHANGE_VISTAR';
  
  public const EXCHANGE_VALUE_EXCHANGE_DAX = 'EXCHANGE_DAX';
  
  public const EXCHANGE_VALUE_EXCHANGE_JCD = 'EXCHANGE_JCD';
  
  public const EXCHANGE_VALUE_EXCHANGE_PLACE_EXCHANGE = 'EXCHANGE_PLACE_EXCHANGE';
  
  public const EXCHANGE_VALUE_EXCHANGE_APPLOVIN = 'EXCHANGE_APPLOVIN';
  
  public const EXCHANGE_VALUE_EXCHANGE_CONNATIX = 'EXCHANGE_CONNATIX';
  
  public const EXCHANGE_VALUE_EXCHANGE_RESET_DIGITAL = 'EXCHANGE_RESET_DIGITAL';
  
  public const EXCHANGE_VALUE_EXCHANGE_HIVESTACK = 'EXCHANGE_HIVESTACK';
  
  public const EXCHANGE_VALUE_EXCHANGE_DRAX = 'EXCHANGE_DRAX';
  
  public const EXCHANGE_VALUE_EXCHANGE_APPLOVIN_GBID = 'EXCHANGE_APPLOVIN_GBID';
  
  public const EXCHANGE_VALUE_EXCHANGE_FYBER_GBID = 'EXCHANGE_FYBER_GBID';
  
  public const EXCHANGE_VALUE_EXCHANGE_UNITY_GBID = 'EXCHANGE_UNITY_GBID';
  
  public const EXCHANGE_VALUE_EXCHANGE_CHARTBOOST_GBID = 'EXCHANGE_CHARTBOOST_GBID';
  
  public const EXCHANGE_VALUE_EXCHANGE_ADMOST_GBID = 'EXCHANGE_ADMOST_GBID';
  
  public const EXCHANGE_VALUE_EXCHANGE_TOPON_GBID = 'EXCHANGE_TOPON_GBID';
  
  public const EXCHANGE_VALUE_EXCHANGE_NETFLIX = 'EXCHANGE_NETFLIX';
  
  public const EXCHANGE_VALUE_EXCHANGE_CORE = 'EXCHANGE_CORE';
  
  public const EXCHANGE_VALUE_EXCHANGE_COMMERCE_GRID = 'EXCHANGE_COMMERCE_GRID';
  
  public const EXCHANGE_VALUE_EXCHANGE_SPOTIFY = 'EXCHANGE_SPOTIFY';
  
  public const EXCHANGE_VALUE_EXCHANGE_TUBI = 'EXCHANGE_TUBI';
  
  public const EXCHANGE_VALUE_EXCHANGE_SNAP = 'EXCHANGE_SNAP';
  
  public const EXCHANGE_VALUE_EXCHANGE_CADENT = 'EXCHANGE_CADENT';
  
  public const ON_SCREEN_POSITION_VALUE_ON_SCREEN_POSITION_UNSPECIFIED = 'ON_SCREEN_POSITION_UNSPECIFIED';
  
  public const ON_SCREEN_POSITION_VALUE_ON_SCREEN_POSITION_UNKNOWN = 'ON_SCREEN_POSITION_UNKNOWN';
  
  public const ON_SCREEN_POSITION_VALUE_ON_SCREEN_POSITION_ABOVE_THE_FOLD = 'ON_SCREEN_POSITION_ABOVE_THE_FOLD';
  
  public const ON_SCREEN_POSITION_VALUE_ON_SCREEN_POSITION_BELOW_THE_FOLD = 'ON_SCREEN_POSITION_BELOW_THE_FOLD';
  
  public const VIDEO_PLAYER_SIZE_VALUE_VIDEO_PLAYER_SIZE_UNSPECIFIED = 'VIDEO_PLAYER_SIZE_UNSPECIFIED';
  
  public const VIDEO_PLAYER_SIZE_VALUE_VIDEO_PLAYER_SIZE_SMALL = 'VIDEO_PLAYER_SIZE_SMALL';
  
  public const VIDEO_PLAYER_SIZE_VALUE_VIDEO_PLAYER_SIZE_LARGE = 'VIDEO_PLAYER_SIZE_LARGE';
  
  public const VIDEO_PLAYER_SIZE_VALUE_VIDEO_PLAYER_SIZE_HD = 'VIDEO_PLAYER_SIZE_HD';
  
  public const VIDEO_PLAYER_SIZE_VALUE_VIDEO_PLAYER_SIZE_UNKNOWN = 'VIDEO_PLAYER_SIZE_UNKNOWN';
  
  public $boolValue;
  
  public $contentDurationValue;
  
  public $contentGenreIdValue;
  
  public $contentStreamTypeValue;
  protected $creativeDimensionValueType = Dimensions::class;
  protected $creativeDimensionValueDataType = '';
  protected $dayAndTimeValueType = DayAndTime::class;
  protected $dayAndTimeValueDataType = '';
  
  public $deviceTypeValue;
  
  public $doubleValue;
  
  public $environmentValue;
  
  public $exchangeValue;
  
  public $int64Value;
  
  public $onScreenPositionValue;
  
  public $stringValue;
  
  public $videoPlayerSizeValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setContentDurationValue($contentDurationValue)
  {
    $this->contentDurationValue = $contentDurationValue;
  }
  
  public function getContentDurationValue()
  {
    return $this->contentDurationValue;
  }
  
  public function setContentGenreIdValue($contentGenreIdValue)
  {
    $this->contentGenreIdValue = $contentGenreIdValue;
  }
  
  public function getContentGenreIdValue()
  {
    return $this->contentGenreIdValue;
  }
  
  public function setContentStreamTypeValue($contentStreamTypeValue)
  {
    $this->contentStreamTypeValue = $contentStreamTypeValue;
  }
  
  public function getContentStreamTypeValue()
  {
    return $this->contentStreamTypeValue;
  }
  
  public function setCreativeDimensionValue(Dimensions $creativeDimensionValue)
  {
    $this->creativeDimensionValue = $creativeDimensionValue;
  }
  
  public function getCreativeDimensionValue()
  {
    return $this->creativeDimensionValue;
  }
  
  public function setDayAndTimeValue(DayAndTime $dayAndTimeValue)
  {
    $this->dayAndTimeValue = $dayAndTimeValue;
  }
  
  public function getDayAndTimeValue()
  {
    return $this->dayAndTimeValue;
  }
  
  public function setDeviceTypeValue($deviceTypeValue)
  {
    $this->deviceTypeValue = $deviceTypeValue;
  }
  
  public function getDeviceTypeValue()
  {
    return $this->deviceTypeValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setEnvironmentValue($environmentValue)
  {
    $this->environmentValue = $environmentValue;
  }
  
  public function getEnvironmentValue()
  {
    return $this->environmentValue;
  }
  
  public function setExchangeValue($exchangeValue)
  {
    $this->exchangeValue = $exchangeValue;
  }
  
  public function getExchangeValue()
  {
    return $this->exchangeValue;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setOnScreenPositionValue($onScreenPositionValue)
  {
    $this->onScreenPositionValue = $onScreenPositionValue;
  }
  
  public function getOnScreenPositionValue()
  {
    return $this->onScreenPositionValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setVideoPlayerSizeValue($videoPlayerSizeValue)
  {
    $this->videoPlayerSizeValue = $videoPlayerSizeValue;
  }
  
  public function getVideoPlayerSizeValue()
  {
    return $this->videoPlayerSizeValue;
  }
}


class_alias(AlgorithmRulesComparisonValue::class, 'Google_Service_DisplayVideo_AlgorithmRulesComparisonValue');
