<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListQaQuestionTagsResponse extends \Google\Collection
{
  protected $collection_key = 'qaQuestionTags';
  
  public $nextPageToken;
  protected $qaQuestionTagsType = GoogleCloudContactcenterinsightsV1QaQuestionTag::class;
  protected $qaQuestionTagsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQaQuestionTags($qaQuestionTags)
  {
    $this->qaQuestionTags = $qaQuestionTags;
  }
  
  public function getQaQuestionTags()
  {
    return $this->qaQuestionTags;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListQaQuestionTagsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListQaQuestionTagsResponse');
