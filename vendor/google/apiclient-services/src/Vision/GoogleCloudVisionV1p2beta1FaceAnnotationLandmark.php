<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1FaceAnnotationLandmark extends \Google\Model
{
  
  public const TYPE_UNKNOWN_LANDMARK = 'UNKNOWN_LANDMARK';
  
  public const TYPE_LEFT_EYE = 'LEFT_EYE';
  
  public const TYPE_RIGHT_EYE = 'RIGHT_EYE';
  
  public const TYPE_LEFT_OF_LEFT_EYEBROW = 'LEFT_OF_LEFT_EYEBROW';
  
  public const TYPE_RIGHT_OF_LEFT_EYEBROW = 'RIGHT_OF_LEFT_EYEBROW';
  
  public const TYPE_LEFT_OF_RIGHT_EYEBROW = 'LEFT_OF_RIGHT_EYEBROW';
  
  public const TYPE_RIGHT_OF_RIGHT_EYEBROW = 'RIGHT_OF_RIGHT_EYEBROW';
  
  public const TYPE_MIDPOINT_BETWEEN_EYES = 'MIDPOINT_BETWEEN_EYES';
  
  public const TYPE_NOSE_TIP = 'NOSE_TIP';
  
  public const TYPE_UPPER_LIP = 'UPPER_LIP';
  
  public const TYPE_LOWER_LIP = 'LOWER_LIP';
  
  public const TYPE_MOUTH_LEFT = 'MOUTH_LEFT';
  
  public const TYPE_MOUTH_RIGHT = 'MOUTH_RIGHT';
  
  public const TYPE_MOUTH_CENTER = 'MOUTH_CENTER';
  
  public const TYPE_NOSE_BOTTOM_RIGHT = 'NOSE_BOTTOM_RIGHT';
  
  public const TYPE_NOSE_BOTTOM_LEFT = 'NOSE_BOTTOM_LEFT';
  
  public const TYPE_NOSE_BOTTOM_CENTER = 'NOSE_BOTTOM_CENTER';
  
  public const TYPE_LEFT_EYE_TOP_BOUNDARY = 'LEFT_EYE_TOP_BOUNDARY';
  
  public const TYPE_LEFT_EYE_RIGHT_CORNER = 'LEFT_EYE_RIGHT_CORNER';
  
  public const TYPE_LEFT_EYE_BOTTOM_BOUNDARY = 'LEFT_EYE_BOTTOM_BOUNDARY';
  
  public const TYPE_LEFT_EYE_LEFT_CORNER = 'LEFT_EYE_LEFT_CORNER';
  
  public const TYPE_RIGHT_EYE_TOP_BOUNDARY = 'RIGHT_EYE_TOP_BOUNDARY';
  
  public const TYPE_RIGHT_EYE_RIGHT_CORNER = 'RIGHT_EYE_RIGHT_CORNER';
  
  public const TYPE_RIGHT_EYE_BOTTOM_BOUNDARY = 'RIGHT_EYE_BOTTOM_BOUNDARY';
  
  public const TYPE_RIGHT_EYE_LEFT_CORNER = 'RIGHT_EYE_LEFT_CORNER';
  
  public const TYPE_LEFT_EYEBROW_UPPER_MIDPOINT = 'LEFT_EYEBROW_UPPER_MIDPOINT';
  
  public const TYPE_RIGHT_EYEBROW_UPPER_MIDPOINT = 'RIGHT_EYEBROW_UPPER_MIDPOINT';
  
  public const TYPE_LEFT_EAR_TRAGION = 'LEFT_EAR_TRAGION';
  
  public const TYPE_RIGHT_EAR_TRAGION = 'RIGHT_EAR_TRAGION';
  
  public const TYPE_LEFT_EYE_PUPIL = 'LEFT_EYE_PUPIL';
  
  public const TYPE_RIGHT_EYE_PUPIL = 'RIGHT_EYE_PUPIL';
  
  public const TYPE_FOREHEAD_GLABELLA = 'FOREHEAD_GLABELLA';
  
  public const TYPE_CHIN_GNATHION = 'CHIN_GNATHION';
  
  public const TYPE_CHIN_LEFT_GONION = 'CHIN_LEFT_GONION';
  
  public const TYPE_CHIN_RIGHT_GONION = 'CHIN_RIGHT_GONION';
  
  public const TYPE_LEFT_CHEEK_CENTER = 'LEFT_CHEEK_CENTER';
  
  public const TYPE_RIGHT_CHEEK_CENTER = 'RIGHT_CHEEK_CENTER';
  protected $positionType = GoogleCloudVisionV1p2beta1Position::class;
  protected $positionDataType = '';
  
  public $type;

  
  public function setPosition(GoogleCloudVisionV1p2beta1Position $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudVisionV1p2beta1FaceAnnotationLandmark::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1FaceAnnotationLandmark');
