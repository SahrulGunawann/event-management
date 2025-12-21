<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1AnnotationValue extends \Google\Model
{
  protected $imageBoundingPolyAnnotationType = GoogleCloudDatalabelingV1beta1ImageBoundingPolyAnnotation::class;
  protected $imageBoundingPolyAnnotationDataType = '';
  protected $imageClassificationAnnotationType = GoogleCloudDatalabelingV1beta1ImageClassificationAnnotation::class;
  protected $imageClassificationAnnotationDataType = '';
  protected $imagePolylineAnnotationType = GoogleCloudDatalabelingV1beta1ImagePolylineAnnotation::class;
  protected $imagePolylineAnnotationDataType = '';
  protected $imageSegmentationAnnotationType = GoogleCloudDatalabelingV1beta1ImageSegmentationAnnotation::class;
  protected $imageSegmentationAnnotationDataType = '';
  protected $textClassificationAnnotationType = GoogleCloudDatalabelingV1beta1TextClassificationAnnotation::class;
  protected $textClassificationAnnotationDataType = '';
  protected $textEntityExtractionAnnotationType = GoogleCloudDatalabelingV1beta1TextEntityExtractionAnnotation::class;
  protected $textEntityExtractionAnnotationDataType = '';
  protected $videoClassificationAnnotationType = GoogleCloudDatalabelingV1beta1VideoClassificationAnnotation::class;
  protected $videoClassificationAnnotationDataType = '';
  protected $videoEventAnnotationType = GoogleCloudDatalabelingV1beta1VideoEventAnnotation::class;
  protected $videoEventAnnotationDataType = '';
  protected $videoObjectTrackingAnnotationType = GoogleCloudDatalabelingV1beta1VideoObjectTrackingAnnotation::class;
  protected $videoObjectTrackingAnnotationDataType = '';

  
  public function setImageBoundingPolyAnnotation(GoogleCloudDatalabelingV1beta1ImageBoundingPolyAnnotation $imageBoundingPolyAnnotation)
  {
    $this->imageBoundingPolyAnnotation = $imageBoundingPolyAnnotation;
  }
  
  public function getImageBoundingPolyAnnotation()
  {
    return $this->imageBoundingPolyAnnotation;
  }
  
  public function setImageClassificationAnnotation(GoogleCloudDatalabelingV1beta1ImageClassificationAnnotation $imageClassificationAnnotation)
  {
    $this->imageClassificationAnnotation = $imageClassificationAnnotation;
  }
  
  public function getImageClassificationAnnotation()
  {
    return $this->imageClassificationAnnotation;
  }
  
  public function setImagePolylineAnnotation(GoogleCloudDatalabelingV1beta1ImagePolylineAnnotation $imagePolylineAnnotation)
  {
    $this->imagePolylineAnnotation = $imagePolylineAnnotation;
  }
  
  public function getImagePolylineAnnotation()
  {
    return $this->imagePolylineAnnotation;
  }
  
  public function setImageSegmentationAnnotation(GoogleCloudDatalabelingV1beta1ImageSegmentationAnnotation $imageSegmentationAnnotation)
  {
    $this->imageSegmentationAnnotation = $imageSegmentationAnnotation;
  }
  
  public function getImageSegmentationAnnotation()
  {
    return $this->imageSegmentationAnnotation;
  }
  
  public function setTextClassificationAnnotation(GoogleCloudDatalabelingV1beta1TextClassificationAnnotation $textClassificationAnnotation)
  {
    $this->textClassificationAnnotation = $textClassificationAnnotation;
  }
  
  public function getTextClassificationAnnotation()
  {
    return $this->textClassificationAnnotation;
  }
  
  public function setTextEntityExtractionAnnotation(GoogleCloudDatalabelingV1beta1TextEntityExtractionAnnotation $textEntityExtractionAnnotation)
  {
    $this->textEntityExtractionAnnotation = $textEntityExtractionAnnotation;
  }
  
  public function getTextEntityExtractionAnnotation()
  {
    return $this->textEntityExtractionAnnotation;
  }
  
  public function setVideoClassificationAnnotation(GoogleCloudDatalabelingV1beta1VideoClassificationAnnotation $videoClassificationAnnotation)
  {
    $this->videoClassificationAnnotation = $videoClassificationAnnotation;
  }
  
  public function getVideoClassificationAnnotation()
  {
    return $this->videoClassificationAnnotation;
  }
  
  public function setVideoEventAnnotation(GoogleCloudDatalabelingV1beta1VideoEventAnnotation $videoEventAnnotation)
  {
    $this->videoEventAnnotation = $videoEventAnnotation;
  }
  
  public function getVideoEventAnnotation()
  {
    return $this->videoEventAnnotation;
  }
  
  public function setVideoObjectTrackingAnnotation(GoogleCloudDatalabelingV1beta1VideoObjectTrackingAnnotation $videoObjectTrackingAnnotation)
  {
    $this->videoObjectTrackingAnnotation = $videoObjectTrackingAnnotation;
  }
  
  public function getVideoObjectTrackingAnnotation()
  {
    return $this->videoObjectTrackingAnnotation;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1AnnotationValue::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1AnnotationValue');
