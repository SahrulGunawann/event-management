<?php


namespace Google\Service\Classroom;

class CourseAlias extends \Google\Model
{
  
  public $alias;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
}


class_alias(CourseAlias::class, 'Google_Service_Classroom_CourseAlias');
