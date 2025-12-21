<?php


namespace Google\Service\Docs;

class NamedStyles extends \Google\Collection
{
  protected $collection_key = 'styles';
  protected $stylesType = NamedStyle::class;
  protected $stylesDataType = 'array';

  
  public function setStyles($styles)
  {
    $this->styles = $styles;
  }
  
  public function getStyles()
  {
    return $this->styles;
  }
}


class_alias(NamedStyles::class, 'Google_Service_Docs_NamedStyles');
