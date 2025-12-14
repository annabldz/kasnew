
<div class="card">
            <div class="card-body">
              <h5 class="card-title">Input Background</h5>
              <form class="row g-3" action="/alumni/filter/savebackground" method="POST" enctype="multipart/form-data" >
                <div class="col-12">
                  <label for="file" class="form-label">Foto Background</label>
                  <input type="file" class="form-control" id="file" name="file" accept="img/" required>
                </div>
                <div class="col-12">
                  <label for="tahun" class="form-label">Tahun Lulusan</label>
                  <select class="form-control" name="tahun">
                    <option>Pilih Tahun Lulusan</option>
                    <option>2022/2023</option>
                    <option>2023/2024</option>
                    <option>2024/2025</option>
                </select>
                </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form>

            </div>
          </div>
            </main>
                </body>
                    </html>
            <!-- Vendor JS Files -->
            <script>
                function validatePassword() {
                    const password = document.getElementById("password").value;
                    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

                    if (!regex.test(password)) {
                        alert("⚠️ Password harus mengandung minimal:\n- 1 huruf besar\n- 1 huruf kecil\n- 1 angka\n- 1 simbol\n- Minimal 8 karakter");
                        return false;  // Prevent form submission if password is invalid
                    }
                    return true;  // Allow form submission if password is valid
                }
            </script>
            