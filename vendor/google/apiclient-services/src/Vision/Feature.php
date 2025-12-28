<?php


namespace Google\Service\Vision;

class Feature extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_FACE_DETECTION = 'FACE_DETECTION';
  
  public const TYPE_LANDMARK_DETECTION = 'LANDMARK_DETECTION';
  
  public const TYPE_LOGO_DETECTION = 'LOGO_DETECTION';
  
  public const TYPE_LABEL_DETECTION = 'LABEL_DETECTION';
  
  public const TYPE_TEXT_DETECTION = 'TEXT_DETECTION';
  
  public const TYPE_DOCUMENT_TEXT_DETECTION = 'DOCUMENT_TEXT_DETECTION';
  
  public const TYPE_SAFE_SEARCH_DETECTION = 'SAFE_SEARCH_DETECTION';
  
  public const TYPE_IMAGE_PROPERTIES = 'IMAGE_PROPERTIES';
  
  public const TYPE_CROP_HINTS = 'CROP_HINTS';
  
  public const TYPE_WEB_DETECTION = 'WEB_DETECTION';
  
  public const TYPE_PRODUCT_SEARCH = 'PRODUCT_SEARCH';
  
  public const TYPE_OBJECT_LOCALIZATION = 'OBJECT_LOCALIZATION';
  
  public $maxResults;
  
  public $model;
  
  public $type;

  
  public function setMaxResults($maxResults)
  {
    $this->maxResults = $maxResults;
  }
  
  public function getMaxResults()
  {
    return $this->maxResults;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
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


class_alias(Feature::class, 'Google_Service_Vision_Feature');
