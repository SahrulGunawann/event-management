<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricBasedInstructionFollowingResult extends \Google\Collection
{
  protected $collection_key = 'rubricCritiqueResults';
  protected $rubricCritiqueResultsType = GoogleCloudAiplatformV1RubricCritiqueResult::class;
  protected $rubricCritiqueResultsDataType = 'array';
  
  public $score;

  
  public function setRubricCritiqueResults($rubricCritiqueResults)
  {
    $this->rubricCritiqueResults = $rubricCritiqueResults;
  }
  
  public function getRubricCritiqueResults()
  {
    return $this->rubricCritiqueResults;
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


class_alias(GoogleCloudAiplatformV1RubricBasedInstructionFollowingResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricBasedInstructionFollowingResult');
