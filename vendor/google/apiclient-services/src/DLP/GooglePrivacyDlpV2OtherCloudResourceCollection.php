<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OtherCloudResourceCollection extends \Google\Model
{
  protected $includeRegexesType = GooglePrivacyDlpV2OtherCloudResourceRegexes::class;
  protected $includeRegexesDataType = '';

  
  public function setIncludeRegexes(GooglePrivacyDlpV2OtherCloudResourceRegexes $includeRegexes)
  {
    $this->includeRegexes = $includeRegexes;
  }
  
  public function getIncludeRegexes()
  {
    return $this->includeRegexes;
  }
}


class_alias(GooglePrivacyDlpV2OtherCloudResourceCollection::class, 'Google_Service_DLP_GooglePrivacyDlpV2OtherCloudResourceCollection');
