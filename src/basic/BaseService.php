<?php

/**
 *+------------------
 * madong
 *+------------------
 * Copyright (c) https://gitee.com/motion-code  All rights reserved.
 *+------------------
 * Author: Mr. April (405784684@qq.com)
 *+------------------
 * Official Website: http://www.madong.tech
 */

namespace madong\laravel\wf\basic;

use madong\services\cache\CacheService;
use support\Db;

abstract class BaseService
{

    use ServicesTrait;

    /**
     * 模型注入
     *
     * @var object
     */
    protected object $dao;

    /**
     * 执行事务
     *
     * @param callable    $closure
     * @param bool        $isTran 是否启用事务
     * @param string|null $framework
     *
     * @return mixed
     */
    public function transaction(callable $closure, bool $isTran = true, ?string $connectionName = null): mixed
    {
        //传入空追加数据库名称
        if (empty($connectionName)) {
            $connectionName = \request()->dataSource ?? config('database.default');
        }
        return $isTran ? Db::connection($connectionName)->transaction($closure) : $closure();
    }

    public function __call($name, $arguments)
    {
        return call_user_func_array([$this->dao, $name], $arguments);
    }
}
