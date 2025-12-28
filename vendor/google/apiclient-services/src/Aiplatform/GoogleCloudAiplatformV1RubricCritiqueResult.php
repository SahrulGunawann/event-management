<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricCritiqueResult extends \Google\Model
{
  
  public $rubric;
  
  public $verdict;

  
  public function setRubric($rubric)
  {
    $this->rubric = $rubric;
  }
  
  public function getRubric()
  {
    return $this->rubric;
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


class_alias(GoogleCloudAiplatformV1RubricCritiqueResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricCritiqueResult');
