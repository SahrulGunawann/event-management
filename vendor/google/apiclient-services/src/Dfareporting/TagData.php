<?php


namespace Google\Service\Dfareporting;

class TagData extends \Google\Model
{
  public const FORMAT_PLACEMENT_TAG_STANDARD = 'PLACEMENT_TAG_STANDARD';
  public const FORMAT_PLACEMENT_TAG_IFRAME_JAVASCRIPT = 'PLACEMENT_TAG_IFRAME_JAVASCRIPT';
  public const FORMAT_PLACEMENT_TAG_IFRAME_ILAYER = 'PLACEMENT_TAG_IFRAME_ILAYER';
  public const FORMAT_PLACEMENT_TAG_INTERNAL_REDIRECT = 'PLACEMENT_TAG_INTERNAL_REDIRECT';
  public const FORMAT_PLACEMENT_TAG_JAVASCRIPT = 'PLACEMENT_TAG_JAVASCRIPT';
  public const FORMAT_PLACEMENT_TAG_INTERSTITIAL_IFRAME_JAVASCRIPT = 'PLACEMENT_TAG_INTERSTITIAL_IFRAME_JAVASCRIPT';
  public const FORMAT_PLACEMENT_TAG_INTERSTITIAL_INTERNAL_REDIRECT = 'PLACEMENT_TAG_INTERSTITIAL_INTERNAL_REDIRECT';
  public const FORMAT_PLACEMENT_TAG_INTERSTITIAL_JAVASCRIPT = 'PLACEMENT_TAG_INTERSTITIAL_JAVASCRIPT';
  public const FORMAT_PLACEMENT_TAG_CLICK_COMMANDS = 'PLACEMENT_TAG_CLICK_COMMANDS';
  public const FORMAT_PLACEMENT_TAG_INSTREAM_VIDEO_PREFETCH = 'PLACEMENT_TAG_INSTREAM_VIDEO_PREFETCH';
  public const FORMAT_PLACEMENT_TAG_TRACKING = 'PLACEMENT_TAG_TRACKING';
  public const FORMAT_PLACEMENT_TAG_TRACKING_IFRAME = 'PLACEMENT_TAG_TRACKING_IFRAME';
  public const FORMAT_PLACEMENT_TAG_TRACKING_JAVASCRIPT = 'PLACEMENT_TAG_TRACKING_JAVASCRIPT';
  public const FORMAT_PLACEMENT_TAG_INSTREAM_VIDEO_PREFETCH_VAST_3 = 'PLACEMENT_TAG_INSTREAM_VIDEO_PREFETCH_VAST_3';
  public const FORMAT_PLACEMENT_TAG_IFRAME_JAVASCRIPT_LEGACY = 'PLACEMENT_TAG_IFRAME_JAVASCRIPT_LEGACY';
  public const FORMAT_PLACEMENT_TAG_JAVASCRIPT_LEGACY = 'PLACEMENT_TAG_JAVASCRIPT_LEGACY';
  public const FORMAT_PLACEMENT_TAG_INTERSTITIAL_IFRAME_JAVASCRIPT_LEGACY = 'PLACEMENT_TAG_INTERSTITIAL_IFRAME_JAVASCRIPT_LEGACY';
  public const FORMAT_PLACEMENT_TAG_INTERSTITIAL_JAVASCRIPT_LEGACY = 'PLACEMENT_TAG_INTERSTITIAL_JAVASCRIPT_LEGACY';
  public const FORMAT_PLACEMENT_TAG_INSTREAM_VIDEO_PREFETCH_VAST_4 = 'PLACEMENT_TAG_INSTREAM_VIDEO_PREFETCH_VAST_4';
  public const FORMAT_PLACEMENT_TAG_TRACKING_THIRD_PARTY_MEASUREMENT = 'PLACEMENT_TAG_TRACKING_THIRD_PARTY_MEASUREMENT';
  
  public $adId;
  
  public $clickTag;
  
  public $creativeId;
  
  public $format;
  
  public $impressionTag;

  
  public function setAdId($adId)
  {
    $this->adId = $adId;
  }
  
  public function getAdId()
  {
    return $this->adId;
  }
  
  public function setClickTag($clickTag)
  {
    $this->clickTag = $clickTag;
  }
  
  public function getClickTag()
  {
    return $this->clickTag;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setImpressionTag($impressionTag)
  {
    $this->impressionTag = $impressionTag;
  }
  
  public function getImpressionTag()
  {
    return $this->impressionTag;
  }
}


class_alias(TagData::class, 'Google_Service_Dfareporting_TagData');
