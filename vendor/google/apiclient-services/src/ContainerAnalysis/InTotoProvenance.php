<?php


namespace Google\Service\ContainerAnalysis;

class InTotoProvenance extends \Google\Collection
{
  protected $collection_key = 'materials';
  protected $builderConfigType = BuilderConfig::class;
  protected $builderConfigDataType = '';
  
  public $materials;
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  protected $recipeType = Recipe::class;
  protected $recipeDataType = '';

  
  public function setBuilderConfig(BuilderConfig $builderConfig)
  {
    $this->builderConfig = $builderConfig;
  }
  
  public function getBuilderConfig()
  {
    return $this->builderConfig;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRecipe(Recipe $recipe)
  {
    $this->recipe = $recipe;
  }
  
  public function getRecipe()
  {
    return $this->recipe;
  }
}


class_alias(InTotoProvenance::class, 'Google_Service_ContainerAnalysis_InTotoProvenance');
