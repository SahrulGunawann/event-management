<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainUpdateQaQuestionTagRequest extends \Google\Model
{
  protected $qaQuestionTagType = GoogleCloudContactcenterinsightsV1mainQaQuestionTag::class;
  protected $qaQuestionTagDataType = '';
  
  public $updateMask;

  
  public function setQaQuestionTag(GoogleCloudContactcenterinsightsV1mainQaQuestionTag $qaQuestionTag)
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


class_alias(GoogleCloudContactcenterinsightsV1mainUpdateQaQuestionTagRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainUpdateQaQuestionTagRequest');
