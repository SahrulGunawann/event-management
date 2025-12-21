<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationMaskAnnotation extends \Google\Collection
{
  protected $collection_key = 'annotationSpecColors';
  protected $annotationSpecColorsType = GoogleCloudAiplatformV1SchemaAnnotationSpecColor::class;
  protected $annotationSpecColorsDataType = 'array';
  
  public $maskGcsUri;

  
  public function setAnnotationSpecColors($annotationSpecColors)
  {
    $this->annotationSpecColors = $annotationSpecColors;
  }
  
  public function getAnnotationSpecColors()
  {
    return $this->annotationSpecColors;
  }
  
  public function setMaskGcsUri($maskGcsUri)
  {
    $this->maskGcsUri = $maskGcsUri;
  }
  
  public function getMaskGcsUri()
  {
    return $this->maskGcsUri;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationMaskAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaImageSegmentationAnnotationMaskAnnotation');
