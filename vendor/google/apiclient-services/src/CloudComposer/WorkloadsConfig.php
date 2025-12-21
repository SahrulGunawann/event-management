<?php


namespace Google\Service\CloudComposer;

class WorkloadsConfig extends \Google\Model
{
  protected $dagProcessorType = DagProcessorResource::class;
  protected $dagProcessorDataType = '';
  protected $schedulerType = SchedulerResource::class;
  protected $schedulerDataType = '';
  protected $triggererType = TriggererResource::class;
  protected $triggererDataType = '';
  protected $webServerType = WebServerResource::class;
  protected $webServerDataType = '';
  protected $workerType = WorkerResource::class;
  protected $workerDataType = '';

  
  public function setDagProcessor(DagProcessorResource $dagProcessor)
  {
    $this->dagProcessor = $dagProcessor;
  }
  
  public function getDagProcessor()
  {
    return $this->dagProcessor;
  }
  
  public function setScheduler(SchedulerResource $scheduler)
  {
    $this->scheduler = $scheduler;
  }
  
  public function getScheduler()
  {
    return $this->scheduler;
  }
  
  public function setTriggerer(TriggererResource $triggerer)
  {
    $this->triggerer = $triggerer;
  }
  
  public function getTriggerer()
  {
    return $this->triggerer;
  }
  
  public function setWebServer(WebServerResource $webServer)
  {
    $this->webServer = $webServer;
  }
  
  public function getWebServer()
  {
    return $this->webServer;
  }
  
  public function setWorker(WorkerResource $worker)
  {
    $this->worker = $worker;
  }
  
  public function getWorker()
  {
    return $this->worker;
  }
}


class_alias(WorkloadsConfig::class, 'Google_Service_CloudComposer_WorkloadsConfig');
