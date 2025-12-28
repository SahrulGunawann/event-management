<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EmbedContentRequest extends \Google\Model
{
  
  public const TASK_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TASK_TYPE_RETRIEVAL_QUERY = 'RETRIEVAL_QUERY';
  
  public const TASK_TYPE_RETRIEVAL_DOCUMENT = 'RETRIEVAL_DOCUMENT';
  
  public const TASK_TYPE_SEMANTIC_SIMILARITY = 'SEMANTIC_SIMILARITY';
  
  public const TASK_TYPE_CLASSIFICATION = 'CLASSIFICATION';
  
  public const TASK_TYPE_CLUSTERING = 'CLUSTERING';
  
  public const TASK_TYPE_QUESTION_ANSWERING = 'QUESTION_ANSWERING';
  
  public const TASK_TYPE_FACT_VERIFICATION = 'FACT_VERIFICATION';
  
  public const TASK_TYPE_CODE_RETRIEVAL_QUERY = 'CODE_RETRIEVAL_QUERY';
  
  public $autoTruncate;
  protected $contentType = GoogleCloudAiplatformV1Content::class;
  protected $contentDataType = '';
  
  public $outputDimensionality;
  
  public $taskType;
  
  public $title;

  
  public function setAutoTruncate($autoTruncate)
  {
    $this->autoTruncate = $autoTruncate;
  }
  
  public function getAutoTruncate()
  {
    return $this->autoTruncate;
  }
  
  public function setContent(GoogleCloudAiplatformV1Content $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setOutputDimensionality($outputDimensionality)
  {
    $this->outputDimensionality = $outputDimensionality;
  }
  
  public function getOutputDimensionality()
  {
    return $this->outputDimensionality;
  }
  
  public function setTaskType($taskType)
  {
    $this->taskType = $taskType;
  }
  
  public function getTaskType()
  {
    return $this->taskType;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudAiplatformV1EmbedContentRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EmbedContentRequest');
