
<div class="card">
            <div class="card-body">
              <h5 class="card-title">Input User</h5>
              <form class="row g-3" action="/alumni/user/saveuser" method="POST" enctype="multipart/form-data" >
                <div class="col-12">
                  <label for="file" class="form-label">Foto</label>
                  <input type="file" class="form-control" id="file" name="file" accept="img/" required>
                </div>
                <div class="col-12">
                  <label for="username" class="form-label">Username</label>
                  <input type="text" class="form-control" id="username" name="username">
                </div>
                <div class="col-12">
                     <label for="username" class="form-label">Password:</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="col-12">
                  <label for="mail" class="form-label">Email</label>
                  <input type="email" class="form-control" id="mail" name="mail">
                </div>
                <div class="col-12">
                  <label for="level" class="form-label">Level</label>
                  <select class="form-control" name="id_group" id="id_group" onchange="setLevel()">
                      <option value="">Pilih Group</option>
                      <option value="1">Super Admin</option>
                      <option value="2">Admin</option>
                  </select>

                </div>
                <div class="text-center">
                  <input type="hidden" name="level" id="level">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form>

            </div>
          </div>
            </main>

<script>
  function setLevel() {
      const idGroup = document.getElementById('id_group').value;
      const levelMap = {
          '1': 'Super Admin',
          '2': 'Admin',
      };

      document.getElementById('level').value = levelMap[idGroup] || '';
  }
</script>

