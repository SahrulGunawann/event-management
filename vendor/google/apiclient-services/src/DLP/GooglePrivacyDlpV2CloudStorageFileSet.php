<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CloudStorageFileSet extends \Google\Model
{
  
  public $url;

  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GooglePrivacyDlpV2CloudStorageFileSet::class, 'Google_Service_DLP_GooglePrivacyDlpV2CloudStorageFileSet');
