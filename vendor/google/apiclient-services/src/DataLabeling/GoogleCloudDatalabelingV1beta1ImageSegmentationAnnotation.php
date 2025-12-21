<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ImageSegmentationAnnotation extends \Google\Model
{
  protected $annotationColorsType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationColorsDataType = 'map';
  
  public $imageBytes;
  
  public $mimeType;

  
  public function setAnnotationColors($annotationColors)
  {
    $this->annotationColors = $annotationColors;
  }
  
  public function getAnnotationColors()
  {
    return $this->annotationColors;
  }
  
  public function setImageBytes($imageBytes)
  {
    $this->imageBytes = $imageBytes;
  }
  
  public function getImageBytes()
  {
    return $this->imageBytes;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ImageSegmentationAnnotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ImageSegmentationAnnotation');
