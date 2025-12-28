<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileSet extends \Google\Model
{
  protected $regexFileSetType = GooglePrivacyDlpV2CloudStorageRegexFileSet::class;
  protected $regexFileSetDataType = '';
  
  public $url;

  
  public function setRegexFileSet(GooglePrivacyDlpV2CloudStorageRegexFileSet $regexFileSet)
  {
    $this->regexFileSet = $regexFileSet;
  }
  
  public function getRegexFileSet()
  {
    return $this->regexFileSet;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GooglePrivacyDlpV2FileSet::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileSet');
