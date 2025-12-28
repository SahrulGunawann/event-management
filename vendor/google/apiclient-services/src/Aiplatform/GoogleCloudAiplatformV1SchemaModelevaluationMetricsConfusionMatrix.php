<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $annotationSpecsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrixAnnotationSpecRef::class;
  protected $annotationSpecsDataType = 'array';
  
  public $rows;

  
  public function setAnnotationSpecs($annotationSpecs)
  {
    $this->annotationSpecs = $annotationSpecs;
  }
  
  public function getAnnotationSpecs()
  {
    return $this->annotationSpecs;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix');
