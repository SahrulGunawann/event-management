<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Rubric extends \Google\Model
{
  
  public const IMPORTANCE_IMPORTANCE_UNSPECIFIED = 'IMPORTANCE_UNSPECIFIED';
  
  public const IMPORTANCE_HIGH = 'HIGH';
  
  public const IMPORTANCE_MEDIUM = 'MEDIUM';
  
  public const IMPORTANCE_LOW = 'LOW';
  protected $contentType = GoogleCloudAiplatformV1RubricContent::class;
  protected $contentDataType = '';
  
  public $importance;
  
  public $rubricId;
  
  public $type;

  
  public function setContent(GoogleCloudAiplatformV1RubricContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setImportance($importance)
  {
    $this->importance = $importance;
  }
  
  public function getImportance()
  {
    return $this->importance;
  }
  
  public function setRubricId($rubricId)
  {
    $this->rubricId = $rubricId;
  }
  
  public function getRubricId()
  {
    return $this->rubricId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAiplatformV1Rubric::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Rubric');
