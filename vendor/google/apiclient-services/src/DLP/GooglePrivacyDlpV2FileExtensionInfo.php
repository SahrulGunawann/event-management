<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileExtensionInfo extends \Google\Model
{
  
  public $fileExtension;

  
  public function setFileExtension($fileExtension)
  {
    $this->fileExtension = $fileExtension;
  }
  
  public function getFileExtension()
  {
    return $this->fileExtension;
  }
}


class_alias(GooglePrivacyDlpV2FileExtensionInfo::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileExtensionInfo');
