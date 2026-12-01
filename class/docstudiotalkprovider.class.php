<?php
/* Copyright (C) 2026		John BOTELLA				<john.botella@thersane.fr>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file    htdocs/docstudio/class/docstudiotalkprovider.class.php
 * \ingroup docstudio
 * \brief   Source « dolitalk »: a file sent in a conversation of the module DoliTalk, read only.
 *
 * Adapter to the read-only access given by DoliTalk (DoliTalkFileAccess): DoliTalk checks on every load that the user
 * still reads the conversation (member who did not leave, or thread of a card with its key and the object readable).
 * Nothing is ever written: a file sent in a conversation is not changed.
 */

dol_include_once('/docstudio/class/docstudiofileprovider.class.php');

/**
 * File of a conversation of DoliTalk
 */
class DocStudioTalkProvider extends DocStudioFileProvider
{
	/** @var DoliTalkFileAccess|null */
	protected $file = null;

	/**
	 * The module DoliTalk is there and gives its read-only access to the files
	 *
	 * @return bool
	 */
	public static function isAvailable()
	{
		return isModEnabled('dolitalk') && (bool) dol_include_once('/dolitalk/class/dolitalkfileaccess.class.php') && class_exists('DoliTalkFileAccess');
	}

	/**
	 * @return array<string,string>
	 */
	public function getRequestParams()
	{
		return array('element' => 'aZ09', 'id' => 'int', 'key' => 'alphanohtml', 'c' => 'int', 'file' => 'int');
	}

	/**
	 * @param array<string,mixed> $params Values of getRequestParams()
	 * @param User                $fuser  User asking for the file
	 * @return int                        1 if the file may be read, 0 if not found, -1 if forbidden
	 */
	public function load(array $params, User $fuser)
	{
		$this->error = '';
		$this->file = null;
		if (!self::isAvailable() || !empty($fuser->socid)) {
			return -1;
		}
		$file = new DoliTalkFileAccess($this->db);
		$res = $file->load($fuser, $params);
		if ($res <= 0) {
			return $res;
		}
		$this->file = $file;

		return 1;
	}

	/**
	 * The thread of a card is checked with a key of the session of the user: the office server (no session) never gets
	 * a file of DoliTalk
	 *
	 * @return bool
	 */
	public function isReadableWithoutSession()
	{
		return false;
	}

	/**
	 * @return string
	 */
	public function getFileName()
	{
		return $this->file ? $this->file->getFileName() : '';
	}

	/**
	 * @return int
	 */
	public function getSize()
	{
		return $this->file ? $this->file->getSize() : 0;
	}

	/**
	 * @return bool
	 */
	public function outputContent()
	{
		if (!$this->file) {
			return false;
		}
		print $this->file->getContent();

		return true;
	}

	/**
	 * @return string Download by DoliTalk
	 */
	public function getDownloadUrl()
	{
		return $this->file ? $this->file->getDownloadUrl() : '';
	}

	/**
	 * @return int
	 */
	public function getModifiedTime()
	{
		return $this->file ? $this->file->getModifiedTime() : 0;
	}

	/**
	 * @return array<string,string|int>
	 */
	public function getParams()
	{
		return $this->file ? $this->file->getParams() : array();
	}

	/**
	 * @return bool
	 */
	public function canReplaceInPlace()
	{
		return false;
	}
}
