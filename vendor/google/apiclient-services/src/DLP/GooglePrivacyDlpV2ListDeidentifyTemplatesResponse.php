<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListDeidentifyTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'deidentifyTemplates';
  protected $deidentifyTemplatesType = GooglePrivacyDlpV2DeidentifyTemplate::class;
  protected $deidentifyTemplatesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeidentifyTemplates($deidentifyTemplates)
  {
    $this->deidentifyTemplates = $deidentifyTemplates;
  }
  
  public function getDeidentifyTemplates()
  {
    return $this->deidentifyTemplates;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GooglePrivacyDlpV2ListDeidentifyTemplatesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListDeidentifyTemplatesResponse');
