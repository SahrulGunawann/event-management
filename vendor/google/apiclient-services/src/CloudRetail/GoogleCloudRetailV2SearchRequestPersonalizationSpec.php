<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestPersonalizationSpec extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_AUTO = 'AUTO';
  
  public const MODE_DISABLED = 'DISABLED';
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestPersonalizationSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestPersonalizationSpec');
