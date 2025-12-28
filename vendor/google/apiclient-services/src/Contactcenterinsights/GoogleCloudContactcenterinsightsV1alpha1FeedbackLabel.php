<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1FeedbackLabel extends \Google\Model
{
  
  public $createTime;
  
  public $label;
  
  public $labeledResource;
  
  public $name;
  protected $qaAnswerLabelType = GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue::class;
  protected $qaAnswerLabelDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setLabeledResource($labeledResource)
  {
    $this->labeledResource = $labeledResource;
  }
  
  public function getLabeledResource()
  {
    return $this->labeledResource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQaAnswerLabel(GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue $qaAnswerLabel)
  {
    $this->qaAnswerLabel = $qaAnswerLabel;
  }
  
  public function getQaAnswerLabel()
  {
    return $this->qaAnswerLabel;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1FeedbackLabel::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1FeedbackLabel');
