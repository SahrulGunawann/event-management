<?php


namespace Google\Service\ContainerAnalysis;

class SlsaProvenance extends \Google\Collection
{
  protected $collection_key = 'materials';
  protected $builderType = SlsaBuilder::class;
  protected $builderDataType = '';
  protected $materialsType = Material::class;
  protected $materialsDataType = 'array';
  protected $metadataType = SlsaMetadata::class;
  protected $metadataDataType = '';
  protected $recipeType = SlsaRecipe::class;
  protected $recipeDataType = '';

  
  public function setBuilder(SlsaBuilder $builder)
  {
    $this->builder = $builder;
  }
  
  public function getBuilder()
  {
    return $this->builder;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
  
  public function setMetadata(SlsaMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRecipe(SlsaRecipe $recipe)
  {
    $this->recipe = $recipe;
  }
  
  public function getRecipe()
  {
    return $this->recipe;
  }
}


class_alias(SlsaProvenance::class, 'Google_Service_ContainerAnalysis_SlsaProvenance');
