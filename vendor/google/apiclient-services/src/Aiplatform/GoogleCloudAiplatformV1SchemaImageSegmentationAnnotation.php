<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaImageSegmentationAnnotation extends \Google\Model
{
  protected $maskAnnotationType = GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationMaskAnnotation::class;
  protected $maskAnnotationDataType = '';
  protected $polygonAnnotationType = GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolygonAnnotation::class;
  protected $polygonAnnotationDataType = '';
  protected $polylineAnnotationType = GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolylineAnnotation::class;
  protected $polylineAnnotationDataType = '';

  
  public function setMaskAnnotation(GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationMaskAnnotation $maskAnnotation)
  {
    $this->maskAnnotation = $maskAnnotation;
  }
  
  public function getMaskAnnotation()
  {
    return $this->maskAnnotation;
  }
  
  public function setPolygonAnnotation(GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolygonAnnotation $polygonAnnotation)
  {
    $this->polygonAnnotation = $polygonAnnotation;
  }
  
  public function getPolygonAnnotation()
  {
    return $this->polygonAnnotation;
  }
  
  public function setPolylineAnnotation(GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationPolylineAnnotation $polylineAnnotation)
  {
    $this->polylineAnnotation = $polylineAnnotation;
  }
  
  public function getPolylineAnnotation()
  {
    return $this->polylineAnnotation;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaImageSegmentationAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaImageSegmentationAnnotation');
