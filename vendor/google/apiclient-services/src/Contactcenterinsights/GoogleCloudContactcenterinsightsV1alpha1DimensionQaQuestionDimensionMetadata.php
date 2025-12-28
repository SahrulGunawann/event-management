<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1DimensionQaQuestionDimensionMetadata extends \Google\Model
{
  
  public $qaQuestionId;
  
  public $qaScorecardId;
  
  public $questionBody;

  
  public function setQaQuestionId($qaQuestionId)
  {
    $this->qaQuestionId = $qaQuestionId;
  }
  
  public function getQaQuestionId()
  {
    return $this->qaQuestionId;
  }
  
  public function setQaScorecardId($qaScorecardId)
  {
    $this->qaScorecardId = $qaScorecardId;
  }
  
  public function getQaScorecardId()
  {
    return $this->qaScorecardId;
  }
  
  public function setQuestionBody($questionBody)
  {
    $this->questionBody = $questionBody;
  }
  
  public function getQuestionBody()
  {
    return $this->questionBody;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1DimensionQaQuestionDimensionMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1DimensionQaQuestionDimensionMetadata');
