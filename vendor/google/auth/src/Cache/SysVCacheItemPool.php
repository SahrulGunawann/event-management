<?php

namespace Google\Auth\Cache;

use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use SysvSemaphore;
use SysvSharedMemory;


class SysVCacheItemPool implements CacheItemPoolInterface
{
    const VAR_KEY = 1;

    const DEFAULT_PROJ = 'A';

    const DEFAULT_SEM_PROJ = 'B';

    const DEFAULT_MEMSIZE = 10000;

    const DEFAULT_PERM = 0600;

    
    private $sysvKey;

    
    private $items;

    
    private $deferredItems;

    
    private $options;

    
    private $hasLoadedItems = false;

    
    private SysvSemaphore|false $semId = false;

    
    private ?int $lockOwnerPid = null;

    
    public function __construct($options = [])
    {
        if (!extension_loaded('sysvshm')) {
            throw new \RuntimeException(
                'sysvshm extension is required to use this ItemPool'
            );
        }
        $this->options = $options + [
            'variableKey' => self::VAR_KEY,
            'proj' => self::DEFAULT_PROJ,
            'semProj' => self::DEFAULT_SEM_PROJ,
            'memsize' => self::DEFAULT_MEMSIZE,
            'perm' => self::DEFAULT_PERM
        ];
        $this->items = [];
        $this->deferredItems = [];
        $this->sysvKey = ftok(__FILE__, $this->options['proj']);

        
        
        if (extension_loaded('sysvsem')) {
            $semKey = ftok(__FILE__, $this->options['semProj']);
            $this->semId = sem_get($semKey, 1, $this->options['perm'], true);
        }
    }

    
    public function getItem($key): CacheItemInterface
    {
        $this->loadItems();
        return current($this->getItems([$key])); 
    }

    
    public function getItems(array $keys = []): iterable
    {
        $this->loadItems();
        $items = [];
        foreach ($keys as $key) {
            $items[$key] = $this->hasItem($key) ?
                clone $this->items[$key] :
                new TypedItem($key);
        }
        return $items;
    }

    
    public function hasItem($key): bool
    {
        $this->loadItems();
        return isset($this->items[$key]) && $this->items[$key]->isHit();
    }

    
    public function clear(): bool
    {
        if (!$this->acquireLock()) {
            return false;
        }

        $this->items = [];
        $this->deferredItems = [];
        $ret = $this->saveCurrentItems();

        $this->resetShm();
        $this->releaseLock();
        return $ret;
    }

    
    public function deleteItem($key): bool
    {
        return $this->deleteItems([$key]);
    }

    
    public function deleteItems(array $keys): bool
    {
        if (!$this->acquireLock()) {
            return false;
        }

        if (!$this->hasLoadedItems) {
            $this->loadItems();
        }

        foreach ($keys as $key) {
            unset($this->items[$key]);
        }
        $ret = $this->saveCurrentItems();

        $this->resetShm();
        $this->releaseLock();
        return $ret;
    }

    
    public function save(CacheItemInterface $item): bool
    {
        if (!$this->acquireLock()) {
            return false;
        }

        if (!$this->hasLoadedItems) {
            $this->loadItems();
        }

        $this->items[$item->getKey()] = $item;
        $ret = $this->saveCurrentItems();
        $this->releaseLock();
        return $ret;
    }

    
    public function saveDeferred(CacheItemInterface $item): bool
    {
        $this->deferredItems[$item->getKey()] = $item;
        return true;
    }

    
    public function commit(): bool
    {
        if (!$this->acquireLock()) {
            return false;
        }

        foreach ($this->deferredItems as $item) {
            if ($this->save($item) === false) {
                $this->releaseLock();
                return false;
            }
        }
        $this->deferredItems = [];
        $this->releaseLock();
        return true;
    }

    
    private function saveCurrentItems()
    {
        if (!$this->acquireLock()) {
            return false;
        }

        if (false !== $shmid = $this->attachShm()) {
            $success = shm_put_var(
                $shmid,
                $this->options['variableKey'],
                $this->items
            );
            shm_detach($shmid);
            $this->releaseLock();
            return $success;
        }
        $this->releaseLock();
        return false;
    }

    
    private function loadItems()
    {
        if (!$this->acquireLock()) {
            return false;
        }

        if (false !== $shmid = $this->attachShm()) {
            $data = @shm_get_var($shmid, $this->options['variableKey']);
            $this->items = $data ?: [];
            shm_detach($shmid);
            $this->hasLoadedItems = true;
            $this->releaseLock();
            return true;
        }
        $this->releaseLock();
        return false;
    }

    private function acquireLock(): bool
    {
        if ($this->semId === false) {
            
            
            
            return true;
        }

        $currentPid = getmypid();
        if ($this->lockOwnerPid === $currentPid) {
            
            return true;
        }

        if (sem_acquire($this->semId)) {
            $this->lockOwnerPid = (int) $currentPid;
            return true;
        }
        return false;
    }

    private function releaseLock(): bool
    {
        if ($this->semId === false || $this->lockOwnerPid !== getmypid()) {
            return true;
        }

        $this->lockOwnerPid = null;
        return sem_release($this->semId);
    }

    private function resetShm(): void
    {
        
        $shmid = @shm_attach($this->sysvKey);
        if ($shmid !== false) {
            @shm_remove($shmid);
            @shm_detach($shmid);
        }
    }

    private function attachShm(): SysvSharedMemory|false
    {
        return shm_attach(
            $this->sysvKey,
            $this->options['memsize'],
            $this->options['perm']
        );
    }
}
