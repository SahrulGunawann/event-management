<?php


namespace Google\Service\AndroidPublisher;

class TextureCompressionFormat extends \Google\Model
{
  
  public const ALIAS_UNSPECIFIED_TEXTURE_COMPRESSION_FORMAT = 'UNSPECIFIED_TEXTURE_COMPRESSION_FORMAT';
  
  public const ALIAS_ETC1_RGB8 = 'ETC1_RGB8';
  
  public const ALIAS_PALETTED = 'PALETTED';
  
  public const ALIAS_THREE_DC = 'THREE_DC';
  
  public const ALIAS_ATC = 'ATC';
  
  public const ALIAS_LATC = 'LATC';
  
  public const ALIAS_DXT1 = 'DXT1';
  
  public const ALIAS_S3TC = 'S3TC';
  
  public const ALIAS_PVRTC = 'PVRTC';
  
  public const ALIAS_ASTC = 'ASTC';
  
  public const ALIAS_ETC2 = 'ETC2';
  
  public $alias;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
}


class_alias(TextureCompressionFormat::class, 'Google_Service_AndroidPublisher_TextureCompressionFormat');
