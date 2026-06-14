Vagrant.configure("2") do |config|
  # Menggunakan OS Ubuntu 22.04 yang stabil
  config.vm.box = "bento/ubuntu-22.04"

  # Script otomatis untuk menginstal Docker di setiap VM
  $install_docker = <<-SCRIPT
    echo "Memulai instalasi Docker..."
    curl -fsSL https://get.docker.com -o get-docker.sh
    sudo sh get-docker.sh
    sudo usermod -aG docker vagrant
    echo "Docker berhasil diinstal!"
  SCRIPT

  # 1. VM DATABASE (MySQL)
  config.vm.define "db" do |db|
    db.vm.hostname = "database-server"
    db.vm.network "private_network", ip: "192.168.56.10"
    db.vm.provision "shell", inline: $install_docker
    db.vm.provider "virtualbox" do |vb|
      vb.memory = "1024"
      vb.cpus = 1
      # Memaksa VM menggunakan DNS/Internet dari laptop host
      vb.customize ["modifyvm", :id, "--natdnshostresolver1", "on"]
    end
  end

  # 2. VM BACKEND (Laravel API)
  config.vm.define "backend" do |backend|
    backend.vm.hostname = "backend-server"
    backend.vm.network "private_network", ip: "192.168.56.20"
    backend.vm.network "forwarded_port", guest: 8000, host: 8000
    backend.vm.provision "shell", inline: $install_docker
    backend.vm.provider "virtualbox" do |vb|
      vb.memory = "1024"
      vb.cpus = 1
      vb.customize ["modifyvm", :id, "--natdnshostresolver1", "on"]
    end
  end

  # 3. VM FRONTEND (Nginx / HTML)
  config.vm.define "frontend" do |frontend|
    frontend.vm.hostname = "frontend-server"
    frontend.vm.network "private_network", ip: "192.168.56.30"
    frontend.vm.network "forwarded_port", guest: 80, host: 8080
    frontend.vm.provision "shell", inline: $install_docker
    frontend.vm.provider "virtualbox" do |vb|
      vb.memory = "1024"
      vb.cpus = 1
      vb.customize ["modifyvm", :id, "--natdnshostresolver1", "on"]
    end
  end
end