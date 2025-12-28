<?php


namespace Google\Service\PagespeedInsights;

class I18n extends \Google\Model
{
  protected $rendererFormattedStringsType = RendererFormattedStrings::class;
  protected $rendererFormattedStringsDataType = '';

  
  public function setRendererFormattedStrings(RendererFormattedStrings $rendererFormattedStrings)
  {
    $this->rendererFormattedStrings = $rendererFormattedStrings;
  }
  
  public function getRendererFormattedStrings()
  {
    return $this->rendererFormattedStrings;
  }
}


class_alias(I18n::class, 'Google_Service_PagespeedInsights_I18n');
