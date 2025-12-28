<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationItem extends \Google\Model
{
  
  public const EVALUATION_ITEM_TYPE_EVALUATION_ITEM_TYPE_UNSPECIFIED = 'EVALUATION_ITEM_TYPE_UNSPECIFIED';
  
  public const EVALUATION_ITEM_TYPE_REQUEST = 'REQUEST';
  
  public const EVALUATION_ITEM_TYPE_RESULT = 'RESULT';
  
  public $createTime;
  
  public $displayName;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $evaluationItemType;
  protected $evaluationRequestType = GoogleCloudAiplatformV1EvaluationRequest::class;
  protected $evaluationRequestDataType = '';
  protected $evaluationResponseType = GoogleCloudAiplatformV1EvaluationResult::class;
  protected $evaluationResponseDataType = '';
  
  public $gcsUri;
  
  public $labels;
  
  public $metadata;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setEvaluationItemType($evaluationItemType)
  {
    $this->evaluationItemType = $evaluationItemType;
  }
  
  public function getEvaluationItemType()
  {
    return $this->evaluationItemType;
  }
  
  public function setEvaluationRequest(GoogleCloudAiplatformV1EvaluationRequest $evaluationRequest)
  {
    $this->evaluationRequest = $evaluationRequest;
  }
  
  public function getEvaluationRequest()
  {
    return $this->evaluationRequest;
  }
  
  public function setEvaluationResponse(GoogleCloudAiplatformV1EvaluationResult $evaluationResponse)
  {
    $this->evaluationResponse = $evaluationResponse;
  }
  
  public function getEvaluationResponse()
  {
    return $this->evaluationResponse;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationItem::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationItem');
