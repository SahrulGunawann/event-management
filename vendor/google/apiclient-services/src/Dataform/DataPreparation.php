<?php


namespace Google\Service\Dataform;

class DataPreparation extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $contentsSqlType = SqlDefinition::class;
  protected $contentsSqlDataType = '';
  
  public $contentsYaml;
  protected $dependencyTargetsType = Target::class;
  protected $dependencyTargetsDataType = 'array';
  
  public $disabled;
  
  public $tags;

  
  public function setContentsSql(SqlDefinition $contentsSql)
  {
    $this->contentsSql = $contentsSql;
  }
  
  public function getContentsSql()
  {
    return $this->contentsSql;
  }
  
  public function setContentsYaml($contentsYaml)
  {
    $this->contentsYaml = $contentsYaml;
  }
  
  public function getContentsYaml()
  {
    return $this->contentsYaml;
  }
  
  public function setDependencyTargets($dependencyTargets)
  {
    $this->dependencyTargets = $dependencyTargets;
  }
  
  public function getDependencyTargets()
  {
    return $this->dependencyTargets;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(DataPreparation::class, 'Google_Service_Dataform_DataPreparation');
