<?php


namespace Google\Service\Classroom;

class CourseMaterialSet extends \Google\Collection
{
  protected $collection_key = 'materials';
  protected $materialsType = CourseMaterial::class;
  protected $materialsDataType = 'array';
  
  public $title;

  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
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


class_alias(CourseMaterialSet::class, 'Google_Service_Classroom_CourseMaterialSet');
