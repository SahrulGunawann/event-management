<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagRequest extends \Google\Model
{
  protected $qaQuestionTagType = GoogleCloudContactcenterinsightsV1QaQuestionTag::class;
  protected $qaQuestionTagDataType = '';
  
  public $updateMask;

  
  public function setQaQuestionTag(GoogleCloudContactcenterinsightsV1QaQuestionTag $qaQuestionTag)
  {
    $this->qaQuestionTag = $qaQuestionTag;
  }
  
  public function getQaQuestionTag()
  {
    return $this->qaQuestionTag;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1UpdateQaQuestionTagRequest');
