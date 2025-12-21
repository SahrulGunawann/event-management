<?php


namespace Google\Service\Classroom;

class ListCourseWorkMaterialResponse extends \Google\Collection
{
  protected $collection_key = 'courseWorkMaterial';
  protected $courseWorkMaterialType = CourseWorkMaterial::class;
  protected $courseWorkMaterialDataType = 'array';
  
  public $nextPageToken;

  
  public function setCourseWorkMaterial($courseWorkMaterial)
  {
    $this->courseWorkMaterial = $courseWorkMaterial;
  }
  
  public function getCourseWorkMaterial()
  {
    return $this->courseWorkMaterial;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCourseWorkMaterialResponse::class, 'Google_Service_Classroom_ListCourseWorkMaterialResponse');
