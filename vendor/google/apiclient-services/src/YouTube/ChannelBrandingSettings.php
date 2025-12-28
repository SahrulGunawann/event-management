<?php


namespace Google\Service\YouTube;

class ChannelBrandingSettings extends \Google\Collection
{
  protected $collection_key = 'hints';
  protected $channelType = ChannelSettings::class;
  protected $channelDataType = '';
  protected $hintsType = PropertyValue::class;
  protected $hintsDataType = 'array';
  protected $imageType = ImageSettings::class;
  protected $imageDataType = '';
  protected $watchType = WatchSettings::class;
  protected $watchDataType = '';

  
  public function setChannel(ChannelSettings $channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setHints($hints)
  {
    $this->hints = $hints;
  }
  
  public function getHints()
  {
    return $this->hints;
  }
  
  public function setImage(ImageSettings $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setWatch(WatchSettings $watch)
  {
    $this->watch = $watch;
  }
  
  public function getWatch()
  {
    return $this->watch;
  }
}


class_alias(ChannelBrandingSettings::class, 'Google_Service_YouTube_ChannelBrandingSettings');
