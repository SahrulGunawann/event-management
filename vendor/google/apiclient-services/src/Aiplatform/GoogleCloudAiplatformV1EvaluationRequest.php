<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRequest extends \Google\Collection
{
  protected $collection_key = 'candidateResponses';
  protected $candidateResponsesType = GoogleCloudAiplatformV1CandidateResponse::class;
  protected $candidateResponsesDataType = 'array';
  protected $goldenResponseType = GoogleCloudAiplatformV1CandidateResponse::class;
  protected $goldenResponseDataType = '';
  protected $promptType = GoogleCloudAiplatformV1EvaluationPrompt::class;
  protected $promptDataType = '';
  protected $rubricsType = GoogleCloudAiplatformV1RubricGroup::class;
  protected $rubricsDataType = 'map';

  
  public function setCandidateResponses($candidateResponses)
  {
    $this->candidateResponses = $candidateResponses;
  }
  
  public function getCandidateResponses()
  {
    return $this->candidateResponses;
  }
  
  public function setGoldenResponse(GoogleCloudAiplatformV1CandidateResponse $goldenResponse)
  {
    $this->goldenResponse = $goldenResponse;
  }
  
  public function getGoldenResponse()
  {
    return $this->goldenResponse;
  }
  
  public function setPrompt(GoogleCloudAiplatformV1EvaluationPrompt $prompt)
  {
    $this->prompt = $prompt;
  }
  
  public function getPrompt()
  {
    return $this->prompt;
  }
  
  public function setRubrics($rubrics)
  {
    $this->rubrics = $rubrics;
  }
  
  public function getRubrics()
  {
    return $this->rubrics;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRequest');
