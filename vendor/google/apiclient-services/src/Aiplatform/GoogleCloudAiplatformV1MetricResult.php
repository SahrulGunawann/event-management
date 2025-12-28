<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetricResult extends \Google\Collection
{
  protected $collection_key = 'rubricVerdicts';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $explanation;
  protected $rubricVerdictsType = GoogleCloudAiplatformV1RubricVerdict::class;
  protected $rubricVerdictsDataType = 'array';
  
  public $score;

  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExplanation($explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
  }
  
  public function setRubricVerdicts($rubricVerdicts)
  {
    $this->rubricVerdicts = $rubricVerdicts;
  }
  
  public function getRubricVerdicts()
  {
    return $this->rubricVerdicts;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudAiplatformV1MetricResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetricResult');
