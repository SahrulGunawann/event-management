<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaEnrollSolutionResponse extends \Google\Model
{
  
  public const ENROLLED_SOLUTION_SOLUTION_TYPE_UNSPECIFIED = 'SOLUTION_TYPE_UNSPECIFIED';
  
  public const ENROLLED_SOLUTION_SOLUTION_TYPE_RECOMMENDATION = 'SOLUTION_TYPE_RECOMMENDATION';
  
  public const ENROLLED_SOLUTION_SOLUTION_TYPE_SEARCH = 'SOLUTION_TYPE_SEARCH';
  
  public $enrolledSolution;

  
  public function setEnrolledSolution($enrolledSolution)
  {
    $this->enrolledSolution = $enrolledSolution;
  }
  
  public function getEnrolledSolution()
  {
    return $this->enrolledSolution;
  }
}


class_alias(GoogleCloudRetailV2alphaEnrollSolutionResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaEnrollSolutionResponse');
