<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BigQueryTableCollection extends \Google\Model
{
  protected $includeRegexesType = GooglePrivacyDlpV2BigQueryRegexes::class;
  protected $includeRegexesDataType = '';

  
  public function setIncludeRegexes(GooglePrivacyDlpV2BigQueryRegexes $includeRegexes)
  {
    $this->includeRegexes = $includeRegexes;
  }
  
  public function getIncludeRegexes()
  {
    return $this->includeRegexes;
  }
}


class_alias(GooglePrivacyDlpV2BigQueryTableCollection::class, 'Google_Service_DLP_GooglePrivacyDlpV2BigQueryTableCollection');
