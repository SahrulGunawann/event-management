<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1Annotation extends \Google\Model
{
  public const ANNOTATION_SENTIMENT_ANNOTATION_SENTIMENT_UNSPECIFIED = 'ANNOTATION_SENTIMENT_UNSPECIFIED';
  
  public const ANNOTATION_SENTIMENT_NEGATIVE = 'NEGATIVE';
  
  public const ANNOTATION_SENTIMENT_POSITIVE = 'POSITIVE';
  public const ANNOTATION_SOURCE_ANNOTATION_SOURCE_UNSPECIFIED = 'ANNOTATION_SOURCE_UNSPECIFIED';
  
  public const ANNOTATION_SOURCE_OPERATOR = 'OPERATOR';
  protected $annotationMetadataType = GoogleCloudDatalabelingV1beta1AnnotationMetadata::class;
  protected $annotationMetadataDataType = '';
  
  public $annotationSentiment;
  
  public $annotationSource;
  protected $annotationValueType = GoogleCloudDatalabelingV1beta1AnnotationValue::class;
  protected $annotationValueDataType = '';
  
  public $name;

  
  public function setAnnotationMetadata(GoogleCloudDatalabelingV1beta1AnnotationMetadata $annotationMetadata)
  {
    $this->annotationMetadata = $annotationMetadata;
  }
  
  public function getAnnotationMetadata()
  {
    return $this->annotationMetadata;
  }
  
  public function setAnnotationSentiment($annotationSentiment)
  {
    $this->annotationSentiment = $annotationSentiment;
  }
  
  public function getAnnotationSentiment()
  {
    return $this->annotationSentiment;
  }
  
  public function setAnnotationSource($annotationSource)
  {
    $this->annotationSource = $annotationSource;
  }
  
  public function getAnnotationSource()
  {
    return $this->annotationSource;
  }
  
  public function setAnnotationValue(GoogleCloudDatalabelingV1beta1AnnotationValue $annotationValue)
  {
    $this->annotationValue = $annotationValue;
  }
  
  public function getAnnotationValue()
  {
    return $this->annotationValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1Annotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1Annotation');
