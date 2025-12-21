<?php


namespace Google\Service\Classroom;

class Criterion extends \Google\Collection
{
  protected $collection_key = 'levels';
  
  public $description;
  
  public $id;
  protected $levelsType = Level::class;
  protected $levelsDataType = 'array';
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLevels($levels)
  {
    $this->levels = $levels;
  }
  
  public function getLevels()
  {
    return $this->levels;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Criterion::class, 'Google_Service_Classroom_Criterion');
