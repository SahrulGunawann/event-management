<?php


namespace Google\Service\AdExchangeBuyerII;

class PlatformContext extends \Google\Collection
{
  protected $collection_key = 'platforms';
  
  public $platforms;

  
  public function setPlatforms($platforms)
  {
    $this->platforms = $platforms;
  }
  
  public function getPlatforms()
  {
    return $this->platforms;
  }
}


class_alias(PlatformContext::class, 'Google_Service_AdExchangeBuyerII_PlatformContext');
