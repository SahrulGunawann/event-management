<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec extends \Google\Collection
{
  
  public const RUBRIC_CONTENT_TYPE_RUBRIC_CONTENT_TYPE_UNSPECIFIED = 'RUBRIC_CONTENT_TYPE_UNSPECIFIED';
  
  public const RUBRIC_CONTENT_TYPE_PROPERTY = 'PROPERTY';
  
  public const RUBRIC_CONTENT_TYPE_NL_QUESTION_ANSWER = 'NL_QUESTION_ANSWER';
  
  public const RUBRIC_CONTENT_TYPE_PYTHON_CODE_ASSERTION = 'PYTHON_CODE_ASSERTION';
  protected $collection_key = 'rubricTypeOntology';
  protected $modelConfigType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig::class;
  protected $modelConfigDataType = '';
  
  public $promptTemplate;
  
  public $rubricContentType;
  
  public $rubricTypeOntology;

  
  public function setModelConfig(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig $modelConfig)
  {
    $this->modelConfig = $modelConfig;
  }
  
  public function getModelConfig()
  {
    return $this->modelConfig;
  }
  
  public function setPromptTemplate($promptTemplate)
  {
    $this->promptTemplate = $promptTemplate;
  }
  
  public function getPromptTemplate()
  {
    return $this->promptTemplate;
  }
  
  public function setRubricContentType($rubricContentType)
  {
    $this->rubricContentType = $rubricContentType;
  }
  
  public function getRubricContentType()
  {
    return $this->rubricContentType;
  }
  
  public function setRubricTypeOntology($rubricTypeOntology)
  {
    $this->rubricTypeOntology = $rubricTypeOntology;
  }
  
  public function getRubricTypeOntology()
  {
    return $this->rubricTypeOntology;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec');
