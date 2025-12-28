<?php


namespace Google\Service\CloudNaturalLanguage;

class ClassificationModelOptions extends \Google\Model
{
  protected $v1ModelType = V1Model::class;
  protected $v1ModelDataType = '';
  protected $v2ModelType = V2Model::class;
  protected $v2ModelDataType = '';

  
  public function setV1Model(V1Model $v1Model)
  {
    $this->v1Model = $v1Model;
  }
  
  public function getV1Model()
  {
    return $this->v1Model;
  }
  
  public function setV2Model(V2Model $v2Model)
  {
    $this->v2Model = $v2Model;
  }
  
  public function getV2Model()
  {
    return $this->v2Model;
  }
}


class_alias(ClassificationModelOptions::class, 'Google_Service_CloudNaturalLanguage_ClassificationModelOptions');
