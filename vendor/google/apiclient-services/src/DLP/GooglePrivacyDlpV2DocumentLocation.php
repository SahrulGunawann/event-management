<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DocumentLocation extends \Google\Model
{
  
  public $fileOffset;

  
  public function setFileOffset($fileOffset)
  {
    $this->fileOffset = $fileOffset;
  }
  
  public function getFileOffset()
  {
    return $this->fileOffset;
  }
}


class_alias(GooglePrivacyDlpV2DocumentLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2DocumentLocation');
