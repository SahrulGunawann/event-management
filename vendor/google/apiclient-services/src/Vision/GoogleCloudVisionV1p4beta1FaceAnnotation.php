<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1FaceAnnotation extends \Google\Collection
{
  
  public const ANGER_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const ANGER_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const ANGER_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const ANGER_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const ANGER_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const ANGER_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public const BLURRED_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const BLURRED_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const BLURRED_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const BLURRED_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const BLURRED_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const BLURRED_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public const HEADWEAR_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const HEADWEAR_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const HEADWEAR_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const HEADWEAR_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const HEADWEAR_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const HEADWEAR_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public const JOY_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const JOY_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const JOY_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const JOY_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const JOY_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const JOY_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public const SORROW_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const SORROW_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const SORROW_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const SORROW_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const SORROW_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const SORROW_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public const SURPRISE_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const SURPRISE_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const SURPRISE_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const SURPRISE_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const SURPRISE_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const SURPRISE_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public const UNDER_EXPOSED_LIKELIHOOD_UNKNOWN = 'UNKNOWN';
  
  public const UNDER_EXPOSED_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const UNDER_EXPOSED_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const UNDER_EXPOSED_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const UNDER_EXPOSED_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const UNDER_EXPOSED_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  protected $collection_key = 'recognitionResult';
  
  public $angerLikelihood;
  
  public $blurredLikelihood;
  protected $boundingPolyType = GoogleCloudVisionV1p4beta1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $detectionConfidence;
  protected $fdBoundingPolyType = GoogleCloudVisionV1p4beta1BoundingPoly::class;
  protected $fdBoundingPolyDataType = '';
  
  public $headwearLikelihood;
  
  public $joyLikelihood;
  
  public $landmarkingConfidence;
  protected $landmarksType = GoogleCloudVisionV1p4beta1FaceAnnotationLandmark::class;
  protected $landmarksDataType = 'array';
  
  public $panAngle;
  protected $recognitionResultType = GoogleCloudVisionV1p4beta1FaceRecognitionResult::class;
  protected $recognitionResultDataType = 'array';
  
  public $rollAngle;
  
  public $sorrowLikelihood;
  
  public $surpriseLikelihood;
  
  public $tiltAngle;
  
  public $underExposedLikelihood;

  
  public function setAngerLikelihood($angerLikelihood)
  {
    $this->angerLikelihood = $angerLikelihood;
  }
  
  public function getAngerLikelihood()
  {
    return $this->angerLikelihood;
  }
  
  public function setBlurredLikelihood($blurredLikelihood)
  {
    $this->blurredLikelihood = $blurredLikelihood;
  }
  
  public function getBlurredLikelihood()
  {
    return $this->blurredLikelihood;
  }
  
  public function setBoundingPoly(GoogleCloudVisionV1p4beta1BoundingPoly $boundingPoly)
  {
    $this->boundingPoly = $boundingPoly;
  }
  
  public function getBoundingPoly()
  {
    return $this->boundingPoly;
  }
  
  public function setDetectionConfidence($detectionConfidence)
  {
    $this->detectionConfidence = $detectionConfidence;
  }
  
  public function getDetectionConfidence()
  {
    return $this->detectionConfidence;
  }
  
  public function setFdBoundingPoly(GoogleCloudVisionV1p4beta1BoundingPoly $fdBoundingPoly)
  {
    $this->fdBoundingPoly = $fdBoundingPoly;
  }
  
  public function getFdBoundingPoly()
  {
    return $this->fdBoundingPoly;
  }
  
  public function setHeadwearLikelihood($headwearLikelihood)
  {
    $this->headwearLikelihood = $headwearLikelihood;
  }
  
  public function getHeadwearLikelihood()
  {
    return $this->headwearLikelihood;
  }
  
  public function setJoyLikelihood($joyLikelihood)
  {
    $this->joyLikelihood = $joyLikelihood;
  }
  
  public function getJoyLikelihood()
  {
    return $this->joyLikelihood;
  }
  
  public function setLandmarkingConfidence($landmarkingConfidence)
  {
    $this->landmarkingConfidence = $landmarkingConfidence;
  }
  
  public function getLandmarkingConfidence()
  {
    return $this->landmarkingConfidence;
  }
  
  public function setLandmarks($landmarks)
  {
    $this->landmarks = $landmarks;
  }
  
  public function getLandmarks()
  {
    return $this->landmarks;
  }
  
  public function setPanAngle($panAngle)
  {
    $this->panAngle = $panAngle;
  }
  
  public function getPanAngle()
  {
    return $this->panAngle;
  }
  
  public function setRecognitionResult($recognitionResult)
  {
    $this->recognitionResult = $recognitionResult;
  }
  
  public function getRecognitionResult()
  {
    return $this->recognitionResult;
  }
  
  public function setRollAngle($rollAngle)
  {
    $this->rollAngle = $rollAngle;
  }
  
  public function getRollAngle()
  {
    return $this->rollAngle;
  }
  
  public function setSorrowLikelihood($sorrowLikelihood)
  {
    $this->sorrowLikelihood = $sorrowLikelihood;
  }
  
  public function getSorrowLikelihood()
  {
    return $this->sorrowLikelihood;
  }
  
  public function setSurpriseLikelihood($surpriseLikelihood)
  {
    $this->surpriseLikelihood = $surpriseLikelihood;
  }
  
  public function getSurpriseLikelihood()
  {
    return $this->surpriseLikelihood;
  }
  
  public function setTiltAngle($tiltAngle)
  {
    $this->tiltAngle = $tiltAngle;
  }
  
  public function getTiltAngle()
  {
    return $this->tiltAngle;
  }
  
  public function setUnderExposedLikelihood($underExposedLikelihood)
  {
    $this->underExposedLikelihood = $underExposedLikelihood;
  }
  
  public function getUnderExposedLikelihood()
  {
    return $this->underExposedLikelihood;
  }
}


class_alias(GoogleCloudVisionV1p4beta1FaceAnnotation::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1FaceAnnotation');
