<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1MarketingInfo extends \Google\Model
{
  protected $defaultLogoType = GoogleCloudChannelV1Media::class;
  protected $defaultLogoDataType = '';
  
  public $description;
  
  public $displayName;

  
  public function setDefaultLogo(GoogleCloudChannelV1Media $defaultLogo)
  {
    $this->defaultLogo = $defaultLogo;
  }
  
  public function getDefaultLogo()
  {
    return $this->defaultLogo;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudChannelV1MarketingInfo::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1MarketingInfo');
