<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequest extends \Google\Collection
{
  
  public const FEEDBACK_LABEL_TYPE_FEEDBACK_LABEL_TYPE_UNSPECIFIED = 'FEEDBACK_LABEL_TYPE_UNSPECIFIED';
  
  public const FEEDBACK_LABEL_TYPE_QUALITY_AI = 'QUALITY_AI';
  
  public const FEEDBACK_LABEL_TYPE_TOPIC_MODELING = 'TOPIC_MODELING';
  
  public const FEEDBACK_LABEL_TYPE_AGENT_ASSIST_SUMMARY = 'AGENT_ASSIST_SUMMARY';
  protected $collection_key = 'templateQaScorecardId';
  
  public $conversationFilter;
  
  public $feedbackLabelType;
  
  public $filter;
  protected $gcsDestinationType = GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestGcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $maxDownloadCount;
  
  public $parent;
  protected $sheetsDestinationType = GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestSheetsDestination::class;
  protected $sheetsDestinationDataType = '';
  
  public $templateQaScorecardId;

  
  public function setConversationFilter($conversationFilter)
  {
    $this->conversationFilter = $conversationFilter;
  }
  
  public function getConversationFilter()
  {
    return $this->conversationFilter;
  }
  
  public function setFeedbackLabelType($feedbackLabelType)
  {
    $this->feedbackLabelType = $feedbackLabelType;
  }
  
  public function getFeedbackLabelType()
  {
    return $this->feedbackLabelType;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGcsDestination(GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestGcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setMaxDownloadCount($maxDownloadCount)
  {
    $this->maxDownloadCount = $maxDownloadCount;
  }
  
  public function getMaxDownloadCount()
  {
    return $this->maxDownloadCount;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setSheetsDestination(GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestSheetsDestination $sheetsDestination)
  {
    $this->sheetsDestination = $sheetsDestination;
  }
  
  public function getSheetsDestination()
  {
    return $this->sheetsDestination;
  }
  
  public function setTemplateQaScorecardId($templateQaScorecardId)
  {
    $this->templateQaScorecardId = $templateQaScorecardId;
  }
  
  public function getTemplateQaScorecardId()
  {
    return $this->templateQaScorecardId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequest');
