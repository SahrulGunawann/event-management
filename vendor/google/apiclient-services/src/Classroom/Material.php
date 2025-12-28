<?php


namespace Google\Service\Classroom;

class Material extends \Google\Model
{
  protected $driveFileType = SharedDriveFile::class;
  protected $driveFileDataType = '';
  protected $formType = Form::class;
  protected $formDataType = '';
  protected $gemType = GeminiGem::class;
  protected $gemDataType = '';
  protected $linkType = Link::class;
  protected $linkDataType = '';
  protected $notebookType = NotebookLmNotebook::class;
  protected $notebookDataType = '';
  protected $youtubeVideoType = YouTubeVideo::class;
  protected $youtubeVideoDataType = '';

  
  public function setDriveFile(SharedDriveFile $driveFile)
  {
    $this->driveFile = $driveFile;
  }
  
  public function getDriveFile()
  {
    return $this->driveFile;
  }
  
  public function setForm(Form $form)
  {
    $this->form = $form;
  }
  
  public function getForm()
  {
    return $this->form;
  }
  
  public function setGem(GeminiGem $gem)
  {
    $this->gem = $gem;
  }
  
  public function getGem()
  {
    return $this->gem;
  }
  
  public function setLink(Link $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setNotebook(NotebookLmNotebook $notebook)
  {
    $this->notebook = $notebook;
  }
  
  public function getNotebook()
  {
    return $this->notebook;
  }
  
  public function setYoutubeVideo(YouTubeVideo $youtubeVideo)
  {
    $this->youtubeVideo = $youtubeVideo;
  }
  
  public function getYoutubeVideo()
  {
    return $this->youtubeVideo;
  }
}


class_alias(Material::class, 'Google_Service_Classroom_Material');
