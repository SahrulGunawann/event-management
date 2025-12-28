<?php


namespace Google\Service\YouTube;

class ChannelSnippet extends \Google\Model
{
  
  public $country;
  
  public $customUrl;
  
  public $defaultLanguage;
  
  public $description;
  protected $localizedType = ChannelLocalization::class;
  protected $localizedDataType = '';
  
  public $publishedAt;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  
  public $title;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setCustomUrl($customUrl)
  {
    $this->customUrl = $customUrl;
  }
  
  public function getCustomUrl()
  {
    return $this->customUrl;
  }
  
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLocalized(ChannelLocalization $localized)
  {
    $this->localized = $localized;
  }
  
  public function getLocalized()
  {
    return $this->localized;
  }
  
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  
  public function setThumbnails(ThumbnailDetails $thumbnails)
  {
    $this->thumbnails = $thumbnails;
  }
  
  public function getThumbnails()
  {
    return $this->thumbnails;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ChannelSnippet::class, 'Google_Service_YouTube_ChannelSnippet');
