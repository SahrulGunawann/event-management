<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestSpellCorrectionSpec extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_SUGGESTION_ONLY = 'SUGGESTION_ONLY';
  
  public const MODE_AUTO = 'AUTO';
  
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


class_alias(GoogleCloudRetailV2SearchRequestSpellCorrectionSpec::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestSpellCorrectionSpec');
