<?php


namespace Google\Service\Webfonts;

class Webfont extends \Google\Collection
{
  protected $collection_key = 'variants';
  protected $axesType = Axis::class;
  protected $axesDataType = 'array';
  
  public $category;
  
  public $colorCapabilities;
  
  public $family;
  
  public $files;
  
  public $kind;
  
  public $lastModified;
  
  public $menu;
  
  public $subsets;
  protected $tagsType = Tag::class;
  protected $tagsDataType = 'array';
  
  public $variants;
  
  public $version;

  
  public function setAxes($axes)
  {
    $this->axes = $axes;
  }
  
  public function getAxes()
  {
    return $this->axes;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setColorCapabilities($colorCapabilities)
  {
    $this->colorCapabilities = $colorCapabilities;
  }
  
  public function getColorCapabilities()
  {
    return $this->colorCapabilities;
  }
  
  public function setFamily($family)
  {
    $this->family = $family;
  }
  
  public function getFamily()
  {
    return $this->family;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastModified($lastModified)
  {
    $this->lastModified = $lastModified;
  }
  
  public function getLastModified()
  {
    return $this->lastModified;
  }
  
  public function setMenu($menu)
  {
    $this->menu = $menu;
  }
  
  public function getMenu()
  {
    return $this->menu;
  }
  
  public function setSubsets($subsets)
  {
    $this->subsets = $subsets;
  }
  
  public function getSubsets()
  {
    return $this->subsets;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVariants($variants)
  {
    $this->variants = $variants;
  }
  
  public function getVariants()
  {
    return $this->variants;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Webfont::class, 'Google_Service_Webfonts_Webfont');
