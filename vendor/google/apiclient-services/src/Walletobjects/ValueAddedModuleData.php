<?php


namespace Google\Service\Walletobjects;

class ValueAddedModuleData extends \Google\Model
{
  protected $bodyType = LocalizedString::class;
  protected $bodyDataType = '';
  protected $headerType = LocalizedString::class;
  protected $headerDataType = '';
  protected $imageType = Image::class;
  protected $imageDataType = '';
  
  public $sortIndex;
  
  public $uri;
  protected $viewConstraintsType = ModuleViewConstraints::class;
  protected $viewConstraintsDataType = '';

  
  public function setBody(LocalizedString $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setHeader(LocalizedString $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setSortIndex($sortIndex)
  {
    $this->sortIndex = $sortIndex;
  }
  
  public function getSortIndex()
  {
    return $this->sortIndex;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setViewConstraints(ModuleViewConstraints $viewConstraints)
  {
    $this->viewConstraints = $viewConstraints;
  }
  
  public function getViewConstraints()
  {
    return $this->viewConstraints;
  }
}


class_alias(ValueAddedModuleData::class, 'Google_Service_Walletobjects_ValueAddedModuleData');
