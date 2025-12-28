<?php


namespace Google\Service\Vision;

class AnnotateImageResponse extends \Google\Collection
{
  protected $collection_key = 'textAnnotations';
  protected $contextType = ImageAnnotationContext::class;
  protected $contextDataType = '';
  protected $cropHintsAnnotationType = CropHintsAnnotation::class;
  protected $cropHintsAnnotationDataType = '';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $faceAnnotationsType = FaceAnnotation::class;
  protected $faceAnnotationsDataType = 'array';
  protected $fullTextAnnotationType = TextAnnotation::class;
  protected $fullTextAnnotationDataType = '';
  protected $imagePropertiesAnnotationType = ImageProperties::class;
  protected $imagePropertiesAnnotationDataType = '';
  protected $labelAnnotationsType = EntityAnnotation::class;
  protected $labelAnnotationsDataType = 'array';
  protected $landmarkAnnotationsType = EntityAnnotation::class;
  protected $landmarkAnnotationsDataType = 'array';
  protected $localizedObjectAnnotationsType = LocalizedObjectAnnotation::class;
  protected $localizedObjectAnnotationsDataType = 'array';
  protected $logoAnnotationsType = EntityAnnotation::class;
  protected $logoAnnotationsDataType = 'array';
  protected $productSearchResultsType = ProductSearchResults::class;
  protected $productSearchResultsDataType = '';
  protected $safeSearchAnnotationType = SafeSearchAnnotation::class;
  protected $safeSearchAnnotationDataType = '';
  protected $textAnnotationsType = EntityAnnotation::class;
  protected $textAnnotationsDataType = 'array';
  protected $webDetectionType = WebDetection::class;
  protected $webDetectionDataType = '';

  
  public function setContext(ImageAnnotationContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setCropHintsAnnotation(CropHintsAnnotation $cropHintsAnnotation)
  {
    $this->cropHintsAnnotation = $cropHintsAnnotation;
  }
  
  public function getCropHintsAnnotation()
  {
    return $this->cropHintsAnnotation;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setFaceAnnotations($faceAnnotations)
  {
    $this->faceAnnotations = $faceAnnotations;
  }
  
  public function getFaceAnnotations()
  {
    return $this->faceAnnotations;
  }
  
  public function setFullTextAnnotation(TextAnnotation $fullTextAnnotation)
  {
    $this->fullTextAnnotation = $fullTextAnnotation;
  }
  
  public function getFullTextAnnotation()
  {
    return $this->fullTextAnnotation;
  }
  
  public function setImagePropertiesAnnotation(ImageProperties $imagePropertiesAnnotation)
  {
    $this->imagePropertiesAnnotation = $imagePropertiesAnnotation;
  }
  
  public function getImagePropertiesAnnotation()
  {
    return $this->imagePropertiesAnnotation;
  }
  
  public function setLabelAnnotations($labelAnnotations)
  {
    $this->labelAnnotations = $labelAnnotations;
  }
  
  public function getLabelAnnotations()
  {
    return $this->labelAnnotations;
  }
  
  public function setLandmarkAnnotations($landmarkAnnotations)
  {
    $this->landmarkAnnotations = $landmarkAnnotations;
  }
  
  public function getLandmarkAnnotations()
  {
    return $this->landmarkAnnotations;
  }
  
  public function setLocalizedObjectAnnotations($localizedObjectAnnotations)
  {
    $this->localizedObjectAnnotations = $localizedObjectAnnotations;
  }
  
  public function getLocalizedObjectAnnotations()
  {
    return $this->localizedObjectAnnotations;
  }
  
  public function setLogoAnnotations($logoAnnotations)
  {
    $this->logoAnnotations = $logoAnnotations;
  }
  
  public function getLogoAnnotations()
  {
    return $this->logoAnnotations;
  }
  
  public function setProductSearchResults(ProductSearchResults $productSearchResults)
  {
    $this->productSearchResults = $productSearchResults;
  }
  
  public function getProductSearchResults()
  {
    return $this->productSearchResults;
  }
  
  public function setSafeSearchAnnotation(SafeSearchAnnotation $safeSearchAnnotation)
  {
    $this->safeSearchAnnotation = $safeSearchAnnotation;
  }
  
  public function getSafeSearchAnnotation()
  {
    return $this->safeSearchAnnotation;
  }
  
  public function setTextAnnotations($textAnnotations)
  {
    $this->textAnnotations = $textAnnotations;
  }
  
  public function getTextAnnotations()
  {
    return $this->textAnnotations;
  }
  
  public function setWebDetection(WebDetection $webDetection)
  {
    $this->webDetection = $webDetection;
  }
  
  public function getWebDetection()
  {
    return $this->webDetection;
  }
}


class_alias(AnnotateImageResponse::class, 'Google_Service_Vision_AnnotateImageResponse');
