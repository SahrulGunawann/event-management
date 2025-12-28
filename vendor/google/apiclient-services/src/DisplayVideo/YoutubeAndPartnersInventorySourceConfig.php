<?php


namespace Google\Service\DisplayVideo;

class YoutubeAndPartnersInventorySourceConfig extends \Google\Model
{
  
  public $includeGoogleTv;
  
  public $includeYoutube;
  
  public $includeYoutubeVideoPartners;

  
  public function setIncludeGoogleTv($includeGoogleTv)
  {
    $this->includeGoogleTv = $includeGoogleTv;
  }
  
  public function getIncludeGoogleTv()
  {
    return $this->includeGoogleTv;
  }
  
  public function setIncludeYoutube($includeYoutube)
  {
    $this->includeYoutube = $includeYoutube;
  }
  
  public function getIncludeYoutube()
  {
    return $this->includeYoutube;
  }
  
  public function setIncludeYoutubeVideoPartners($includeYoutubeVideoPartners)
  {
    $this->includeYoutubeVideoPartners = $includeYoutubeVideoPartners;
  }
  
  public function getIncludeYoutubeVideoPartners()
  {
    return $this->includeYoutubeVideoPartners;
  }
}


class_alias(YoutubeAndPartnersInventorySourceConfig::class, 'Google_Service_DisplayVideo_YoutubeAndPartnersInventorySourceConfig');
