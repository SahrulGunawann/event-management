<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolylineAnnotation extends \Google\Collection
{
  protected $collection_key = 'vertexes';
  
  public $annotationSpecId;
  
  public $displayName;
  protected $vertexesType = GoogleCloudAiplatformV1SchemaVertex::class;
  protected $vertexesDataType = 'array';

  
  public function setAnnotationSpecId($annotationSpecId)
  {
    $this->annotationSpecId = $annotationSpecId;
  }
  
  public function getAnnotationSpecId()
  {
    return $this->annotationSpecId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setVertexes($vertexes)
  {
    $this->vertexes = $vertexes;
  }
  
  public function getVertexes()
  {
    return $this->vertexes;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolylineAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolylineAnnotation');
