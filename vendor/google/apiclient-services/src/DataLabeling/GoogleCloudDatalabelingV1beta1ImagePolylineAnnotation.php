<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ImagePolylineAnnotation extends \Google\Model
{
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';
  protected $normalizedPolylineType = GoogleCloudDatalabelingV1beta1NormalizedPolyline::class;
  protected $normalizedPolylineDataType = '';
  protected $polylineType = GoogleCloudDatalabelingV1beta1Polyline::class;
  protected $polylineDataType = '';

  
  public function setAnnotationSpec(GoogleCloudDatalabelingV1beta1AnnotationSpec $annotationSpec)
  {
    $this->annotationSpec = $annotationSpec;
  }
  
  public function getAnnotationSpec()
  {
    return $this->annotationSpec;
  }
  
  public function setNormalizedPolyline(GoogleCloudDatalabelingV1beta1NormalizedPolyline $normalizedPolyline)
  {
    $this->normalizedPolyline = $normalizedPolyline;
  }
  
  public function getNormalizedPolyline()
  {
    return $this->normalizedPolyline;
  }
  
  public function setPolyline(GoogleCloudDatalabelingV1beta1Polyline $polyline)
  {
    $this->polyline = $polyline;
  }
  
  public function getPolyline()
  {
    return $this->polyline;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ImagePolylineAnnotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ImagePolylineAnnotation');
