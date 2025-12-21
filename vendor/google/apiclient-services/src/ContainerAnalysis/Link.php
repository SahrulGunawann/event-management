<?php


namespace Google\Service\ContainerAnalysis;

class Link extends \Google\Collection
{
  protected $collection_key = 'products';
  protected $byproductsType = ByProducts::class;
  protected $byproductsDataType = '';
  public $command;
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  protected $materialsType = GrafeasV1beta1IntotoArtifact::class;
  protected $materialsDataType = 'array';
  protected $productsType = GrafeasV1beta1IntotoArtifact::class;
  protected $productsDataType = 'array';

  
  public function setByproducts(ByProducts $byproducts)
  {
    $this->byproducts = $byproducts;
  }
  
  public function getByproducts()
  {
    return $this->byproducts;
  }
  public function setCommand($command)
  {
    $this->command = $command;
  }
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
}


class_alias(Link::class, 'Google_Service_ContainerAnalysis_Link');
