<?php


namespace Google\Service\AndroidPublisher;

class AndroidSdks extends \Google\Collection
{
  protected $collection_key = 'sdkLevels';
  
  public $sdkLevels;

  
  public function setSdkLevels($sdkLevels)
  {
    $this->sdkLevels = $sdkLevels;
  }
  
  public function getSdkLevels()
  {
    return $this->sdkLevels;
  }
}


class_alias(AndroidSdks::class, 'Google_Service_AndroidPublisher_AndroidSdks');
