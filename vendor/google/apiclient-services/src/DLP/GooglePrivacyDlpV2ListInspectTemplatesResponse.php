<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListInspectTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'inspectTemplates';
  protected $inspectTemplatesType = GooglePrivacyDlpV2InspectTemplate::class;
  protected $inspectTemplatesDataType = 'array';
  
  public $nextPageToken;

  
  public function setInspectTemplates($inspectTemplates)
  {
    $this->inspectTemplates = $inspectTemplates;
  }
  
  public function getInspectTemplates()
  {
    return $this->inspectTemplates;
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


class_alias(GooglePrivacyDlpV2ListInspectTemplatesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListInspectTemplatesResponse');
