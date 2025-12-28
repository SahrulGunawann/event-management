<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstance extends \Google\Model
{
  protected $agentDataType = GoogleCloudAiplatformV1EvaluationInstanceAgentData::class;
  protected $agentDataDataType = '';
  protected $otherDataType = GoogleCloudAiplatformV1EvaluationInstanceMapInstance::class;
  protected $otherDataDataType = '';
  protected $promptType = GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class;
  protected $promptDataType = '';
  protected $referenceType = GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class;
  protected $referenceDataType = '';
  protected $responseType = GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class;
  protected $responseDataType = '';
  protected $rubricGroupsType = GoogleCloudAiplatformV1RubricGroup::class;
  protected $rubricGroupsDataType = 'map';

  
  public function setAgentData(GoogleCloudAiplatformV1EvaluationInstanceAgentData $agentData)
  {
    $this->agentData = $agentData;
  }
  
  public function getAgentData()
  {
    return $this->agentData;
  }
  
  public function setOtherData(GoogleCloudAiplatformV1EvaluationInstanceMapInstance $otherData)
  {
    $this->otherData = $otherData;
  }
  
  public function getOtherData()
  {
    return $this->otherData;
  }
  
  public function setPrompt(GoogleCloudAiplatformV1EvaluationInstanceInstanceData $prompt)
  {
    $this->prompt = $prompt;
  }
  
  public function getPrompt()
  {
    return $this->prompt;
  }
  
  public function setReference(GoogleCloudAiplatformV1EvaluationInstanceInstanceData $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
  
  public function setResponse(GoogleCloudAiplatformV1EvaluationInstanceInstanceData $response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
  
  public function setRubricGroups($rubricGroups)
  {
    $this->rubricGroups = $rubricGroups;
  }
  
  public function getRubricGroups()
  {
    return $this->rubricGroups;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstance');
