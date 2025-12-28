<?php


namespace Google\Service\FirebaseAppHosting;

class BuildSource extends \Google\Model
{
  protected $archiveType = ArchiveSource::class;
  protected $archiveDataType = '';
  protected $codebaseType = CodebaseSource::class;
  protected $codebaseDataType = '';
  protected $containerType = ContainerSource::class;
  protected $containerDataType = '';

  
  public function setArchive(ArchiveSource $archive)
  {
    $this->archive = $archive;
  }
  
  public function getArchive()
  {
    return $this->archive;
  }
  
  public function setCodebase(CodebaseSource $codebase)
  {
    $this->codebase = $codebase;
  }
  
  public function getCodebase()
  {
    return $this->codebase;
  }
  
  public function setContainer(ContainerSource $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
}


class_alias(BuildSource::class, 'Google_Service_FirebaseAppHosting_BuildSource');
