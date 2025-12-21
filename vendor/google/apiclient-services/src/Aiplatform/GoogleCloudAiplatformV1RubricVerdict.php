<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricVerdict extends \Google\Model
{
  protected $evaluatedRubricType = GoogleCloudAiplatformV1Rubric::class;
  protected $evaluatedRubricDataType = '';
  
  public $reasoning;
  
  public $verdict;

  
  public function setEvaluatedRubric(GoogleCloudAiplatformV1Rubric $evaluatedRubric)
  {
    $this->evaluatedRubric = $evaluatedRubric;
  }
  
  public function getEvaluatedRubric()
  {
    return $this->evaluatedRubric;
  }
  
  public function setReasoning($reasoning)
  {
    $this->reasoning = $reasoning;
  }
  
  public function getReasoning()
  {
    return $this->reasoning;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(GoogleCloudAiplatformV1RubricVerdict::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricVerdict');
